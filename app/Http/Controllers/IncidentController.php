<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class IncidentController extends Controller
{
    // Liste tous les incidents
    public function index(Request $request)
{
    $query = Incident::with(['user', 'categorie'])
                ->where('user_id', auth()->id());

    // Recherche par titre
    if ($request->filled('search')) {
        $query->where('titre', 'like', '%' . $request->search . '%');
    }

    // Filtre par type
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // Filtre par statut
    if ($request->filled('statut')) {
        $query->where('statut', $request->statut);
    }

    // Filtre par priorité
    if ($request->filled('priorite')) {
        $query->where('priorite', $request->priorite);
    }

    $incidents = $query->latest()->get();

    return view('incidents.index', compact('incidents'));
}

    // Sauvegarder un nouvel incident
    public function store(Request $request)
    {
        $request->validate([
            'titre'        => 'required|min:3|max:255',
            'description'  => 'required|min:10',
            'type'         => 'required',
            'priorite'     => 'required',
            'categorie_id' => 'required|exists:categories,id',
            'url_suspecte' => 'nullable|url',
        ]);

        Incident::create([
            'titre'        => $request->titre,
            'description'  => $request->description,
            'type'         => $request->type,
            'priorite'     => $request->priorite,
            'statut'       => 'nouveau',
            'url_suspecte' => $request->url_suspecte,
            'categorie_id' => $request->categorie_id,
            'user_id'      => auth()->id(),
        ]);

        return redirect()->route('incidents.index')
                         ->with('success', 'Incident signalé avec succès !');
    }

    // Formulaire de modification
    public function edit(Incident $incident)
    {
        $categories = Category::all();
        return view('incidents.edit', compact('incident', 'categories'));
    }

    // Sauvegarder la modification
    public function update(Request $request, Incident $incident)
    {
        $request->validate([
            'titre'        => 'required|min:3|max:255',
            'description'  => 'required|min:10',
            'type'         => 'required',
            'priorite'     => 'required',
            'statut'       => 'required',
            'categorie_id' => 'required|exists:categories,id',
            'url_suspecte' => 'nullable|url',
        ]);

        $incident->update($request->all());

        return redirect()->route('incidents.index')
                         ->with('success', 'Incident mis à jour !');
    }

    // Supprimer un incident
    public function destroy(Incident $incident)
    {
        $incident->delete();
        return redirect()->route('incidents.index')
                         ->with('success', 'Incident supprimé !');
    }
    public function exportPdf() {
        $incidents = Incident::with(['categorie'])
                ->where('user_id', auth()->id())
                ->latest()
                ->get();

        $pdf = Pdf::loadView('incidents.pdf', compact('incidents'))
              ->setPaper('a4', 'landscape');

        return $pdf->download('phishtrack-incidents.pdf');
}
}