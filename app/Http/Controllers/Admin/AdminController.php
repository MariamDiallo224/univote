<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sondage;
use App\Models\Vote;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Tableau de bord admin
    public function dashboard()
    {
        $totalUsers    = User::count();
        $totalSondages = Sondage::count();
        $totalVotes    = Vote::count();
        $sondagesActifs = Sondage::actif()->count();

        $derniersUsers    = User::latest()->take(5)->get();
        $derniersSondages = Sondage::withCount('votes')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSondages',
            'totalVotes',
            'sondagesActifs',
            'derniersUsers',
            'derniersSondages'
        ));
    }

    // Liste des utilisateurs
    public function utilisateurs()
    {
        $users = User::withCount(['sondages', 'votes'])
                     ->latest()
                     ->paginate(15);

        return view('admin.utilisateurs', compact('users'));
    }

    // Supprimer un utilisateur
    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.utilisateurs')
                             ->with('error', 'Impossible de supprimer un administrateur.');
        }

        $user->delete();

        return redirect()->route('admin.utilisateurs')
                         ->with('success', 'Utilisateur supprimé avec succès.');
    }

    // Liste des sondages (admin)
    public function sondages()
    {
        $sondages = Sondage::with('user')
                           ->withCount('votes')
                           ->latest()
                           ->paginate(15);

        return view('admin.sondages', compact('sondages'));
    }

    // Supprimer un sondage (admin)
    public function deleteSondage(Sondage $sondage)
    {
        $sondage->delete();

        return redirect()->route('admin.sondages')
                         ->with('success', 'Sondage supprimé avec succès.');
    }

    // Clôturer un sondage
    public function cloturerSondage(Sondage $sondage)
    {
        $sondage->update(['statut' => 'clos']);

        return redirect()->route('admin.sondages')
                         ->with('success', 'Sondage clôturé avec succès.');
    }
}