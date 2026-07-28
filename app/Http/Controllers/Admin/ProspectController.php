<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prospect;
use Illuminate\Http\Request;

class ProspectController extends Controller
{
    

    public function index(Request $request)
    {
        $query = Prospect::with('commercial');
        if ($request->filled('status'))  $query->where('status', $request->status);
        if ($request->filled('source'))  $query->where('source', $request->source);
        if ($request->filled('search'))  {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name','like',"%$s%")->orWhere('company','like',"%$s%")->orWhere('phone','like',"%$s%"));
        }
        $prospects = $query->latest()->paginate(15)->withQueryString();
        return view('admin.prospects.index', compact('prospects'));
    }

    public function create() { return view('admin.prospects.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'company'      => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email',
            'source'       => 'required|in:google,facebook,whatsapp,telephone,email',
            'status'       => 'required|in:nouveau,contacte,devis_envoye,gagne,perdu',
            'notes'        => 'nullable|string',
            'next_followup'=> 'nullable|date',
        ]);
        $data['user_id'] = auth()->id();
        Prospect::create($data);
        return redirect()->route('admin.prospects.index')->with('success', 'Prospect ajouté.');
    }

    public function show(Prospect $prospect)   { return view('admin.prospects.show', compact('prospect')); }
    public function edit(Prospect $prospect)   { return view('admin.prospects.edit', compact('prospect')); }

    public function update(Request $request, Prospect $prospect)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'company'      => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email',
            'source'       => 'required|in:google,facebook,whatsapp,telephone,email',
            'status'       => 'required|in:nouveau,contacte,devis_envoye,gagne,perdu',
            'notes'        => 'nullable|string',
            'next_followup'=> 'nullable|date',
        ]);
        $prospect->update($data);
        return redirect()->route('admin.prospects.index')->with('success', 'Prospect mis à jour.');
    }

    public function destroy(Prospect $prospect)
    {
        $prospect->delete();
        return redirect()->route('admin.prospects.index')->with('success', 'Prospect supprimé.');
    }
}
