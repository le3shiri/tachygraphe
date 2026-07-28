<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    

    public function index()
    {
        $equipments = Equipment::orderBy('next_calibration_date')->get();
        return view('admin.equipments.index', compact('equipments'));
    }

    public function create() { return view('admin.equipments.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                   => 'required|string|max:255',
            'brand'                  => 'nullable|string|max:100',
            'model'                  => 'nullable|string|max:100',
            'serial_number'          => 'nullable|string|max:100',
            'purchase_date'          => 'nullable|date',
            'last_calibration_date'  => 'nullable|date',
            'next_calibration_date'  => 'nullable|date',
            'status'                 => 'required|in:operationnel,en_maintenance,hors_service',
            'notes'                  => 'nullable|string',
        ]);
        Equipment::create($data);
        return redirect()->route('admin.equipments.index')->with('success', 'Équipement ajouté.');
    }

    public function show(Equipment $equipment)   { return view('admin.equipments.show', compact('equipment')); }
    public function edit(Equipment $equipment)   { return view('admin.equipments.edit', compact('equipment')); }

    public function update(Request $request, Equipment $equipment)
    {
        $data = $request->validate([
            'name'                   => 'required|string|max:255',
            'brand'                  => 'nullable|string|max:100',
            'model'                  => 'nullable|string|max:100',
            'serial_number'          => 'nullable|string|max:100',
            'last_calibration_date'  => 'nullable|date',
            'next_calibration_date'  => 'nullable|date',
            'status'                 => 'required|in:operationnel,en_maintenance,hors_service',
            'notes'                  => 'nullable|string',
        ]);
        $equipment->update($data);
        return redirect()->route('admin.equipments.index')->with('success', 'Équipement mis à jour.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->route('admin.equipments.index')->with('success', 'Équipement supprimé.');
    }
}
