<?php

namespace App\Http\Controllers;

use App\Models\Sondage;
use App\Models\Option;
use App\Http\Requests\StoreSondageRequest;
use Illuminate\Http\Request;

class SondageController extends Controller
{
    public function index()
    {
        $sondages = Sondage::withCount('votes')->latest()->paginate(9);
        return view('sondages.index', compact('sondages'));
    }

    public function create()
    {
        return view('sondages.create');
    }

    public function store(StoreSondageRequest $request)
    {
        $sondage = Sondage::create([
            'titre'       => $request->titre,
            'description' => $request->description,
            'question'    => $request->question,
            'date_debut'  => $request->date_debut,
            'date_fin'    => $request->date_fin,
            'statut'      => 'actif',
            'user_id'     => auth()->id(),
        ]);

        foreach ($request->options as $index => $texte) {
            if (!empty(trim($texte))) {
                Option::create([
                    'texte_option' => trim($texte),
                    'ordre'        => $index + 1,
                    'sondage_id'   => $sondage->id,
                ]);
            }
        }

        return redirect()->route('sondages.show', $sondage)
                         ->with('success', 'Sondage créé avec succès !');
    }

    public function show(Sondage $sondage)
    {
        $sondage->load('options', 'user');
        $aVote = auth()->user()->aVote($sondage);
        return view('sondages.show', compact('sondage', 'aVote'));
    }

    public function edit(Sondage $sondage)
    {
        if ($sondage->user_id !== auth()->id()) {
            return redirect()->route('dashboard')
                             ->with('error', 'Vous n\'êtes pas autorisé à modifier ce sondage.');
        }
        if ($sondage->statut !== 'brouillon') {
            return redirect()->route('sondages.show', $sondage)
                             ->with('error', 'Impossible de modifier un sondage déjà actif ou clos.');
        }
        $sondage->load('options');
        return view('sondages.edit', compact('sondage'));
    }

    public function update(StoreSondageRequest $request, Sondage $sondage)
    {
        if ($sondage->user_id !== auth()->id()) {
            return redirect()->route('dashboard')->with('error', 'Action non autorisée.');
        }

        $sondage->update([
            'titre'       => $request->titre,
            'description' => $request->description,
            'question'    => $request->question,
            'date_debut'  => $request->date_debut,
            'date_fin'    => $request->date_fin,
        ]);

        $sondage->options()->delete();

        foreach ($request->options as $index => $texte) {
            if (!empty(trim($texte))) {
                Option::create([
                    'texte_option' => trim($texte),
                    'ordre'        => $index + 1,
                    'sondage_id'   => $sondage->id,
                ]);
            }
        }

        return redirect()->route('sondages.show', $sondage)
                         ->with('success', 'Sondage modifié avec succès !');
    }

    public function destroy(Sondage $sondage)
    {
        if ($sondage->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return redirect()->route('dashboard')->with('error', 'Action non autorisée.');
        }
        $sondage->delete();
        return redirect()->route('dashboard')->with('success', 'Sondage supprimé avec succès.');
    }
}
