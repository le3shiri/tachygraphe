<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Vehicle;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    

    public function index(Request $request)
    {
        $query = Appointment::with(['client', 'vehicle', 'service'])
            ->orderBy('scheduled_at', 'desc');

        if ($request->filled('status'))
            $query->where('status', $request->status);
        if ($request->filled('date'))
            $query->whereDate('scheduled_at', $request->date);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('client', fn($q) => $q->where('contact_name', 'like', "%$s%")->orWhere('company', 'like', "%$s%"));
        }

        $appointments = $query->paginate(15)->withQueryString();
        $services = Service::where('active', true)->get();
        $clients  = Client::where('active', true)->orderBy('contact_name')->get();

        return view('admin.appointments.index', compact('appointments', 'services', 'clients'));
    }

    public function create()
    {
        $clients  = Client::where('active', true)->orderBy('contact_name')->get();
        $services = Service::where('active', true)->orderBy('order')->get();
        return view('admin.appointments.create', compact('clients', 'services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'        => 'required|exists:clients,id',
            'vehicle_id'       => 'nullable|exists:vehicles,id',
            'service_id'       => 'nullable|exists:services,id',
            'scheduled_at'     => 'required|date',
            'duration_minutes' => 'nullable|integer|min:15',
            'status'           => 'required|in:planifie,confirme,en_cours,termine,annule',
            'notes'            => 'nullable|string',
        ]);

        $appointment = Appointment::create($data);

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Rendez-vous créé avec succès.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['client', 'vehicle', 'service', 'technician']);
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $clients  = Client::where('active', true)->orderBy('contact_name')->get();
        $services = Service::where('active', true)->orderBy('order')->get();
        $vehicles = $appointment->client ? $appointment->client->vehicles : collect();
        return view('admin.appointments.edit', compact('appointment', 'clients', 'services', 'vehicles'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'client_id'        => 'required|exists:clients,id',
            'vehicle_id'       => 'nullable|exists:vehicles,id',
            'service_id'       => 'nullable|exists:services,id',
            'scheduled_at'     => 'required|date',
            'duration_minutes' => 'nullable|integer|min:15',
            'status'           => 'required|in:planifie,confirme,en_cours,termine,annule',
            'notes'            => 'nullable|string',
        ]);

        $appointment->update($data);

        // Update vehicle last check date if appointment is completed
        if ($data['status'] === 'termine' && $appointment->vehicle_id) {
            $appointment->vehicle->update([
                'last_check_date' => $appointment->scheduled_at->toDateString(),
                'next_check_date' => $appointment->scheduled_at->addYear()->toDateString(),
            ]);
        }

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Rendez-vous mis à jour.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')
            ->with('success', 'Rendez-vous supprimé.');
    }

    // AJAX: get vehicles for a client
    public function vehiclesByClient(Client $client)
    {
        return response()->json($client->vehicles()->select('id','plate','brand','model')->get());
    }
}
