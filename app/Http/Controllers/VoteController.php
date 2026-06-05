<?php

namespace App\Http\Controllers;

use App\Models\Sondage;
use App\Models\Vote;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    // Enregistrer un vote
    public function store(Request $request, Sondage $sondage)
    {
        // Vérifier que le sondage est actif
        if (!$sondage->estActif()) {
            return redirect()->route('sondages.show', $sondage)
                             ->with('error', 'Ce sondage n\'est plus actif.');
        }

        // Vérifier que l'utilisateur n'a pas déjà voté
        if (auth()->user()->aVote($sondage)) {
            return redirect()->route('sondages.show', $sondage)
                             ->with('error', 'Vous avez déjà voté pour ce sondage.');
        }

        // Valider l'option choisie
        $request->validate([
            'option_id' => 'required|exists:options,id',
        ], [
            'option_id.required' => 'Veuillez sélectionner une option.',
            'option_id.exists'   => 'Option invalide.',
        ]);

        // Vérifier que l'option appartient bien à ce sondage
        $option = $sondage->options()->findOrFail($request->option_id);

        // Enregistrer le vote
        Vote::create([
            'user_id'    => auth()->id(),
            'sondage_id' => $sondage->id,
            'option_id'  => $option->id,
            'date_vote'  => now(),
        ]);

        return redirect()->route('votes.resultats', $sondage)
                         ->with('success', 'Votre vote a été enregistré avec succès !');
    }

    // Afficher les résultats avec graphiques
    public function resultats(Sondage $sondage)
    {
        $sondage->load('options.votes', 'user');
        $totalVotes = $sondage->totalVotes();

        // Préparer les données pour Chart.js
        $labels     = $sondage->options->pluck('texte_option')->toArray();
        $data       = $sondage->options->map(fn($o) => $o->nombreVotes())->toArray();
        $pourcentages = $sondage->options->map(fn($o) => $o->pourcentage())->toArray();

        // Couleurs pour le graphique
        $couleurs = [
            '#4f46e5', '#10b981', '#f59e0b', '#ef4444',
            '#8b5cf6', '#06b6d4', '#ec4899', '#14b8a6',
        ];

        $aVote = auth()->user()->aVote($sondage);

        return view('votes.resultats', compact(
            'sondage',
            'totalVotes',
            'labels',
            'data',
            'pourcentages',
            'couleurs',
            'aVote'
        ));
    }
}