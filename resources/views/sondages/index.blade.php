@extends('layouts.app')

@section('title', 'Tous les sondages')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1">
            <i class="bi bi-bar-chart text-primary"></i> Tous les sondages
        </h1>
        <p class="text-muted mb-0">Participez aux sondages disponibles</p>
    </div>
    <a href="{{ route('sondages.create') }}" class="btn btn-primary btn-lg">
        <i class="bi bi-plus-circle"></i> Créer un sondage
    </a>
</div>

@if($sondages->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
        <p class="text-muted mt-3 fs-5">Aucun sondage disponible pour le moment.</p>
        <a href="{{ route('sondages.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Créer le premier sondage
        </a>
    </div>
@else
    <div class="row">
        @foreach($sondages as $sondage)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100" style="transition: transform 0.2s;"
                 onmouseover="this.style.transform='translateY(-4px)'"
                 onmouseout="this.style.transform='translateY(0)'">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        @if($sondage->statut === 'actif' && $sondage->estActif())
                            <span class="badge-actif">
                                <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Actif
                            </span>
                        @elseif($sondage->statut === 'clos')
                            <span class="badge-clos">Clos</span>
                        @else
                            <span class="badge-brouillon">Brouillon</span>
                        @endif
                        <small class="text-muted">
                            <i class="bi bi-clock"></i>
                            {{ $sondage->date_fin->format('d/m/Y') }}
                        </small>
                    </div>

                    <h5 class="card-title fw-bold">{{ $sondage->titre }}</h5>
                    <p class="card-text text-muted small mb-3">
                        {{ Str::limit($sondage->description ?? $sondage->question, 90) }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-check2-circle text-success"></i>
                            {{ $sondage->votes_count }} vote(s)
                        </small>
                        <small class="text-muted">
                            <i class="bi bi-person"></i> {{ $sondage->user->nom }}
                        </small>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pb-4 px-4">
                    @if(auth()->user()->aVote($sondage))
                        <a href="{{ route('votes.resultats', $sondage) }}"
                           class="btn btn-success w-100">
                            <i class="bi bi-bar-chart"></i> Voir les résultats
                        </a>
                    @elseif($sondage->estActif())
                        <a href="{{ route('sondages.show', $sondage) }}"
                           class="btn btn-primary w-100">
                            <i class="bi bi-hand-index"></i> Participer
                        </a>
                    @else
                        <a href="{{ route('votes.resultats', $sondage) }}"
                           class="btn btn-outline-secondary w-100">
                            <i class="bi bi-bar-chart"></i> Voir les résultats
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $sondages->links() }}
    </div>
@endif

@endsection
