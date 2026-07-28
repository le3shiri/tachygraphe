<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    

    public function index()
    {
        $services = Service::orderBy('order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create() { return view('admin.services.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_fr'         => 'required|string|max:255',
            'name_ar'         => 'nullable|string|max:255',
            'name_en'         => 'nullable|string|max:255',
            'description_fr'  => 'nullable|string',
            'duration_minutes'=> 'nullable|integer|min:15',
            'price'           => 'nullable|numeric|min:0',
            'icon'            => 'nullable|string|max:50',
            'order'           => 'nullable|integer',
        ]);
        Service::create($data);
        return redirect()->route('admin.services.index')->with('success', 'Service créé.');
    }

    public function edit(Service $service) { return view('admin.services.edit', compact('service')); }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name_fr'         => 'required|string|max:255',
            'name_ar'         => 'nullable|string|max:255',
            'name_en'         => 'nullable|string|max:255',
            'description_fr'  => 'nullable|string',
            'duration_minutes'=> 'nullable|integer|min:15',
            'price'           => 'nullable|numeric|min:0',
            'icon'            => 'nullable|string|max:50',
            'active'          => 'boolean',
            'order'           => 'nullable|integer',
        ]);
        $service->update($data);
        return redirect()->route('admin.services.index')->with('success', 'Service mis à jour.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service supprimé.');
    }

    public function show(Service $service) { return view('admin.services.show', compact('service')); }
}
