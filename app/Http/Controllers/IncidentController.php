<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Notification;

class IncidentController extends Controller
{
// Liste tous les incidents
    public function index(Request $request)
    {
        $query = Incident::with(['user', 'categorie'])
                    ->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $query->where('titre', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        $incidents = $query->latest()->paginate(5);

        return view('incidents.index', compact('incidents'));
    }

    // Page détail
    public function show(Incident $incident)
    {
        return view('incidents.show', compact('incident'));
    }

    // Formulaire d'ajout
    public function create()
    {
        $categories = Category::all();
        return view('incidents.create', compact('categories'));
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
                    // Notification automatique
            $notifMessage = 'Nouvel incident signalé : ' . $request->titre;
            $notifIcon = '🆕';
            $notifType = 'info';

            if ($request->priorite == 'haute') {
                $notifMessage = '🚨 Incident HAUTE priorité : ' . $request->titre;
                $notifIcon = '🚨';
                $notifType = 'danger';
            }

            Notification::create([
                'user_id'     => auth()->id(),
                'titre'       => 'Nouvel incident signalé',
                'message'     => $notifMessage,
                'type'        => $notifType,
                'icon'        => $notifIcon,
                'incident_id' => Incident::latest()->first()->id,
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
// Notification de mise à jour
        $icon = '✏️';
        $type = 'info';
        $msg  = 'Incident mis à jour : ' . $incident->titre;

        if ($request->statut == 'resolu') {
            $icon = '✅';
            $type = 'success';
            $msg  = 'Incident résolu : ' . $incident->titre;
        } elseif ($request->statut == 'en_cours') {
            $icon = '⏳';
            $type = 'warning';
            $msg  = 'Incident en cours : ' . $incident->titre;
        }

        Notification::create([
            'user_id'     => auth()->id(),
            'titre'       => 'Incident mis à jour',
            'message'     => $msg,
            'type'        => $type,
            'icon'        => $icon,
            'incident_id' => $incident->id,
        ]);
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

    // Export PDF
    public function exportPdf()
    {
        $incidents = Incident::with(['categorie'])
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->get();

        $pdf = Pdf::loadView('incidents.pdf', compact('incidents'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('phishtrack-incidents.pdf');
    }
}
