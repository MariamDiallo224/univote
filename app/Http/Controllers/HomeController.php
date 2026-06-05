<?php

namespace App\Http\Controllers;

use App\Models\Sondage;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Page d'accueil publique
    public function index()
    {
        $sondagesActifs = Sondage::actif()
                                 ->withCount('votes')
                                 ->latest()
                                 ->take(6)
                                 ->get();

        $totalSondages  = Sondage::count();
        $totalVotes     = Vote::count();
        $totalUsers     = User::count();

        return view('home', compact(
            'sondagesActifs',
            'totalSondages',
            'totalVotes',
            'totalUsers'
        ));
    }

    // Dashboard utilisateur connecté
    public function dashboard()
    {
        $user = auth()->user();

        // Mes sondages créés
        $mesSondages = Sondage::where('user_id', $user->id)
                              ->withCount('votes')
                              ->latest()
                              ->get();

        // Sondages auxquels j'ai participé
        $sondagesVotes = Sondage::whereHas('votes', function ($q) use ($user) {
                                    $q->where('user_id', $user->id);
                                })
                                ->withCount('votes')
                                ->latest()
                                ->get();

        // Sondages actifs disponibles (auxquels je n'ai pas encore voté)
        $sondagesDisponibles = Sondage::actif()
                                      ->whereDoesntHave('votes', function ($q) use ($user) {
                                          $q->where('user_id', $user->id);
                                      })
                                      ->withCount('votes')
                                      ->latest()
                                      ->get();

        return view('dashboard', compact(
            'mesSondages',
            'sondagesVotes',
            'sondagesDisponibles'
        ));
    }
}