@extends('layouts.app')

@section('title', 'Administration')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1">
            <i class="bi bi-shield-lock-fill text-danger"></i> Tableau de bord Admin
        </h1>
        <p class="text-muted mb-0">Bienvenue, {{ auth()->user()->nom }} — Espace administrateur</p>
    </div>
    <span class="badge bg-danger px-3 py-2 fs-6">
        <i class="bi bi-shield-fill"></i> Administrateur
    </span>
</div>

{{-- Statistiques --}}
<div class="row mb-5">
    <div class="col-md-3 mb-3">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #4f46e5, #7c3aed);">
            <div class="card-body text-white p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Utilisateurs</p>
                        <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <i class="bi bi-people-fill opacity-50" style="font-size: 3rem;"></i>
                </div>
                <a href="{{ route('admin.utilisateurs') }}" class="text-white opacity-75 small">
                    Gérer <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #10b981, #059669);">
            <div class="card-body text-white p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Sondages</p>
                        <h2 class="fw-bold mb-0">{{ $totalSondages }}</h2>
                    </div>
                    <i class="bi bi-bar-chart-fill opacity-50" style="font-size: 3rem;"></i>
                </div>
                <a href="{{ route('admin.sondages') }}" class="text-white opacity-75 small">
                    Gérer <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div class="card-body text-white p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Votes</p>
                        <h2 class="fw-bold mb-0">{{ $totalVotes }}</h2>
                    </div>
                    <i class="bi bi-check2-circle opacity-50" style="font-size: 3rem;"></i>
                </div>
                <span class="text-white opacity-75 small">Total enregistrés</span>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
            <div class="card-body text-white p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Actifs</p>
                        <h2 class="fw-bold mb-0">{{ $sondagesActifs }}</h2>
                    </div>
                    <i class="bi bi-lightning-fill opacity-50" style="font-size: 3rem;"></i>
                </div>
                <span class="text-white opacity-75 small">Sondages en cours</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Derniers utilisateurs --}}
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">
                    <i class="bi bi-people text-primary"></i> Derniers inscrits
                </span>
                <a href="{{ route('admin.utilisateurs') }}" class="btn btn-sm btn-outline-primary">
                    Voir tous
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Inscrit le</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($derniersUsers as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->nom }}</td>
                            <td class="text-muted small">{{ $user->email }}</td>
                            <td>
                                @if($user->isAdmin())
                                    <span class="badge bg-danger">Admin</span>
                                @else
                                    <span class="badge bg-secondary">User</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Derniers sondages --}}
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                <span class="fw-semibold">
                    <i class="bi bi-bar-chart text-primary"></i> Derniers sondages
                </span>
                <a href="{{ route('admin.sondages') }}" class="btn btn-sm btn-outline-primary">
                    Voir tous
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Statut</th>
                            <th>Votes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($derniersSondages as $sondage)
                        <tr>
                            <td class="fw-semibold">{{ Str::limit($sondage->titre, 30) }}</td>
                            <td>
                                @if($sondage->statut === 'actif')
                                    <span class="badge-actif">Actif</span>
                                @elseif($sondage->statut === 'clos')
                                    <span class="badge-clos">Clos</span>
                                @else
                                    <span class="badge-brouillon">Brouillon</span>
                                @endif
                            </td>
                            <td>{{ $sondage->votes_count }}</td>
                            <td>
                                <a href="{{ route('votes.resultats', $sondage) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-bar-chart"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection