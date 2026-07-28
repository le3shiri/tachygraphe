<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    

    public function index(Request $request)
    {
        $query = Client::withCount('vehicles');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('contact_name','like',"%$s%")->orWhere('company','like',"%$s%")->orWhere('phone','like',"%$s%"));
        }
        $clients = $query->orderBy('contact_name')->paginate(15)->withQueryString();
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company'      => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'notes'        => 'nullable|string',
        ]);
        Client::create($data);
        return redirect()->route('admin.clients.index')->with('success', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        $client->load(['vehicles', 'appointments.service']);
        return view('admin.clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'company'      => 'nullable|string|max:255',
            'contact_name' => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string',
            'city'         => 'nullable|string|max:100',
            'notes'        => 'nullable|string',
            'active'       => 'boolean',
        ]);
        $client->update($data);
        return redirect()->route('admin.clients.show', $client)->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('admin.clients.index')->with('success', 'Client supprimé.');
    }
}
