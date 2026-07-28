<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Client;
use Illuminate\Http\Request;
use Carbon\Carbon;

class VehicleController extends Controller
{
    

    public function index(Request $request)
    {
        $query = Vehicle::with('client');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('plate','like',"%$s%")->orWhere('brand','like',"%$s%"));
        }
        if ($request->filled('urgency')) {
            $days = match($request->urgency) {
                'expired'  => [-999, -1],
                'critical' => [0, 7],
                'urgent'   => [8, 15],
                'warning'  => [16, 30],
                default    => null
            };
            if ($days) {
                $query->whereNotNull('next_check_date')
                      ->whereDate('next_check_date', '>=', now()->addDays($days[0]))
                      ->whereDate('next_check_date', '<=', now()->addDays($days[1]));
            }
        }
        $vehicles = $query->orderBy('next_check_date')->paginate(15)->withQueryString();
        $clients  = Client::where('active', true)->orderBy('contact_name')->get();
        return view('admin.vehicles.index', compact('vehicles', 'clients'));
    }

    public function create()
    {
        $clients = Client::where('active', true)->orderBy('contact_name')->get();
        return view('admin.vehicles.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'         => 'required|exists:clients,id',
            'plate'             => 'required|string|max:20|unique:vehicles',
            'type'              => 'required|in:camion,autocar,utilitaire,voiture',
            'brand'             => 'nullable|string|max:100',
            'model'             => 'nullable|string|max:100',
            'year'              => 'nullable|integer|min:1990|max:' . date('Y'),
            'vin'               => 'nullable|string|max:50',
            'tachograph_type'   => 'nullable|string',
            'tachograph_serial' => 'nullable|string',
            'last_check_date'   => 'nullable|date',
            'next_check_date'   => 'nullable|date',
            'status'            => 'required|in:conforme,non_conforme,en_attente',
            'notes'             => 'nullable|string',
        ]);
        $vehicle = Vehicle::create($data);

        // Auto-create alerts for this vehicle
        if ($vehicle->next_check_date) {
            $this->createAlerts($vehicle);
        }

        return redirect()->route('admin.vehicles.index')->with('success', 'Véhicule ajouté.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['client','appointments.service','alerts']);
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $clients = Client::where('active', true)->orderBy('contact_name')->get();
        return view('admin.vehicles.edit', compact('vehicle', 'clients'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'client_id'         => 'required|exists:clients,id',
            'plate'             => 'required|string|max:20|unique:vehicles,plate,'.$vehicle->id,
            'type'              => 'required|in:camion,autocar,utilitaire,voiture',
            'brand'             => 'nullable|string|max:100',
            'model'             => 'nullable|string|max:100',
            'year'              => 'nullable|integer|min:1990|max:' . date('Y'),
            'tachograph_type'   => 'nullable|string',
            'tachograph_serial' => 'nullable|string',
            'last_check_date'   => 'nullable|date',
            'next_check_date'   => 'nullable|date',
            'status'            => 'required|in:conforme,non_conforme,en_attente',
            'notes'             => 'nullable|string',
        ]);
        $vehicle->update($data);

        // Recreate alerts if date changed
        if ($vehicle->wasChanged('next_check_date') && $vehicle->next_check_date) {
            $vehicle->alerts()->delete();
            $this->createAlerts($vehicle);
        }

        return redirect()->route('admin.vehicles.show', $vehicle)->with('success', 'Véhicule mis à jour.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('admin.vehicles.index')->with('success', 'Véhicule supprimé.');
    }

    private function createAlerts(Vehicle $vehicle): void
    {
        foreach ([30, 15, 7, 1] as $days) {
            $vehicle->alerts()->create([
                'type'         => 'verification',
                'trigger_date' => $vehicle->next_check_date,
                'days_before'  => $days,
                'channel'      => 'email',
                'sent'         => false,
            ]);
        }
    }
}
