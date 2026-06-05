@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1">
            <i class="bi bi-speedometer2 text-primary"></i>
            Bonjour, {{ auth()->user()->nom }} !
        </h1>
        <p class="text-muted mb-0">Bienvenue sur votre tableau de bord UniVote</p>
    </div>
    <a href="{{ route('sondages.create') }}" class="btn btn-primary btn-lg">
        <i class="bi bi-plus-circle"></i> Nouveau sondage
    </a>
</div>

{{-- Statistiques rapides --}}
<div class="row mb-5">
    <div class="col-md-4 mb-3">
        <div class="card border-0 h-100" style="background: #eef2ff;">
            <div class="card-body d-flex align-items-center p-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 60px; height: 60px; background: #4f46e5;">
                    <i class="bi bi-bar-chart-fill text-white" style="font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-primary mb-0">{{ $mesSondages->count() }}</h3>
                    <p class="text-muted mb-0 small">Mes sondages</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 h-100" style="background: #f0fdf4;">
            <div class="card-body d-flex align-items-center p-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 60px; height: 60px; background: #10b981;">
                    <i class="bi bi-check2-circle text-white" style="font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-success mb-0">{{ $sondagesVotes->count() }}</h3>
                    <p class="text-muted mb-0 small">Votes effectués</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 h-100" style="background: #fff7ed;">
            <div class="card-body d-flex align-items-center p-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                     style="width: 60px; height: 60px; background: #f59e0b;">
                    <i class="bi bi-lightning-fill text-white" style="font-size: 1.5rem;"></i>
                </div>
                <div>
                    <h3 class="fw-bold text-warning mb-0">{{ $sondagesDisponibles->count() }}</h3>
                    <p class="text-muted mb-0 small">Sondages disponibles</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Sondages disponibles --}}
@if($sondagesDisponibles->count() > 0)
<div class="mb-5">
    <h4 class="fw-bold mb-3">
        <i class="bi bi-lightning-fill text-warning"></i>
        Sondages disponibles pour vous
    </h4>
    <div class="row">
        @foreach($sondagesDisponibles as $sondage)
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge-actif">
                            <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Actif
                        </span>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i>
                            Jusqu'au {{ $sondage->date_fin->format('d/m/Y') }}
                        </small>
                    </div>
                    <h6 class="fw-bold">{{ $sondage->titre }}</h6>
                    <p class="text-muted small mb-3">{{ Str::limit($sondage->question, 80) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-check2-circle"></i> {{ $sondage->votes_count }} vote(s)
                        </small>
                        <a href="{{ route('sondages.show', $sondage) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-hand-index"></i> Voter
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Mes sondages --}}
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-bar-chart text-primary"></i> Mes sondages
        </h4>
        <a href="{{ route('sondages.create') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-plus"></i> Nouveau
        </a>
    </div>

    @if($mesSondages->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Vous n'avez pas encore créé de sondage.</p>
                <a href="{{ route('sondages.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Créer mon premier sondage
                </a>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Statut</th>
                            <th>Votes</th>
                            <th>Date fin</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mesSondages as $sondage)
                        <tr>
                            <td class="fw-semibold">{{ Str::limit($sondage->titre, 40) }}</td>
                            <td>
                                @if($sondage->statut === 'actif')
                                    <span class="badge-actif">Actif</span>
                                @elseif($sondage->statut === 'clos')
                                    <span class="badge-clos">Clos</span>
                                @else
                                    <span class="badge-brouillon">Brouillon</span>
                                @endif
                            </td>
                            <td>
                                <i class="bi bi-check2-circle text-success"></i>
                                {{ $sondage->votes_count }}
                            </td>
                            <td>{{ $sondage->date_fin->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('sondages.show', $sondage) }}"
                                   class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('votes.resultats', $sondage) }}"
                                   class="btn btn-sm btn-outline-success me-1">
                                    <i class="bi bi-bar-chart"></i>
                                </a>
                                @if($sondage->statut === 'brouillon')
                                <a href="{{ route('sondages.edit', $sondage) }}"
                                   class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                                <form method="POST" action="{{ route('sondages.destroy', $sondage) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer ce sondage ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

{{-- Historique des votes --}}
@if($sondagesVotes->count() > 0)
<div class="mb-5">
    <h4 class="fw-bold mb-3">
        <i class="bi bi-clock-history text-secondary"></i> Mon historique de votes
    </h4>
    <div class="row">
        @foreach($sondagesVotes as $sondage)
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold">{{ $sondage->titre }}</h6>
                    <p class="text-muted small mb-3">{{ Str::limit($sondage->question, 80) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-success">
                            <i class="bi bi-check2"></i> Voté
                        </span>
                        <a href="{{ route('votes.resultats', $sondage) }}"
                           class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-bar-chart"></i> Résultats
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection