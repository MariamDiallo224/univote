@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

{{-- Hero Section --}}
<div class="row align-items-center py-5 mb-5" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border-radius: 16px; color: white; padding: 40px !important;">
    <div class="col-lg-7 ps-5">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-check2-square"></i> UniVote
        </h1>
        <p class="lead mb-4" style="opacity: 0.9;">
            La plateforme de vote en ligne simple, sécurisée et accessible à tous.
            Créez vos sondages, participez aux votes et consultez les résultats en temps réel.
        </p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3 fw-semibold">
                <i class="bi bi-person-plus"></i> Commencer gratuitement
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg me-3 fw-semibold">
                <i class="bi bi-speedometer2"></i> Mon tableau de bord
            </a>
            <a href="{{ route('sondages.create') }}" class="btn btn-outline-light btn-lg">
                <i class="bi bi-plus-circle"></i> Créer un sondage
            </a>
        @endguest
    </div>
    <div class="col-lg-5 text-center d-none d-lg-block">
        <i class="bi bi-bar-chart-fill" style="font-size: 8rem; opacity: 0.3;"></i>
    </div>
</div>

{{-- Statistiques --}}
<div class="row text-center mb-5">
    <div class="col-md-4 mb-3">
        <div class="card h-100 border-0" style="background: #eef2ff;">
            <div class="card-body py-4">
                <i class="bi bi-bar-chart-fill text-primary mb-2" style="font-size: 2.5rem;"></i>
                <h2 class="fw-bold text-primary">{{ $totalSondages }}</h2>
                <p class="text-muted mb-0">Sondages créés</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100 border-0" style="background: #f0fdf4;">
            <div class="card-body py-4">
                <i class="bi bi-check-circle-fill text-success mb-2" style="font-size: 2.5rem;"></i>
                <h2 class="fw-bold text-success">{{ $totalVotes }}</h2>
                <p class="text-muted mb-0">Votes enregistrés</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card h-100 border-0" style="background: #fdf4ff;">
            <div class="card-body py-4">
                <i class="bi bi-people-fill text-purple mb-2" style="font-size: 2.5rem; color: #7c3aed;"></i>
                <h2 class="fw-bold" style="color: #7c3aed;">{{ $totalUsers }}</h2>
                <p class="text-muted mb-0">Utilisateurs inscrits</p>
            </div>
        </div>
    </div>
</div>

{{-- Sondages actifs --}}
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-lightning-fill text-warning"></i> Sondages en cours
        </h2>
        @auth
            <a href="{{ route('sondages.index') }}" class="btn btn-outline-primary">
                Voir tous <i class="bi bi-arrow-right"></i>
            </a>
        @endauth
    </div>

    @if($sondagesActifs->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <p class="text-muted mt-3 fs-5">Aucun sondage actif pour le moment.</p>
            @auth
                <a href="{{ route('sondages.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Créer le premier sondage
                </a>
            @endauth
        </div>
    @else
        <div class="row">
            @foreach($sondagesActifs as $sondage)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100" style="transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge-actif">
                                <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Actif
                            </span>
                            <small class="text-muted">
                                <i class="bi bi-clock"></i>
                                Jusqu'au {{ $sondage->date_fin->format('d/m/Y') }}
                            </small>
                        </div>
                        <h5 class="card-title fw-bold">{{ $sondage->titre }}</h5>
                        <p class="card-text text-muted small">
                            {{ Str::limit($sondage->description, 80) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">
                                <i class="bi bi-check2-circle"></i>
                                {{ $sondage->votes_count }} vote(s)
                            </small>
                            <small class="text-muted">
                                <i class="bi bi-person"></i>
                                {{ $sondage->user->nom }}
                            </small>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-4 px-4">
                        @auth
                            <a href="{{ route('sondages.show', $sondage) }}" class="btn btn-primary w-100">
                                <i class="bi bi-hand-index"></i> Participer
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Se connecter pour voter
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Comment ça marche --}}
<div class="py-5 mb-4">
    <h2 class="fw-bold text-center mb-5">Comment ça marche ?</h2>
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width: 80px; height: 80px; background: #eef2ff;">
                <i class="bi bi-person-plus-fill text-primary" style="font-size: 2rem;"></i>
            </div>
            <h5 class="fw-bold">1. Inscrivez-vous</h5>
            <p class="text-muted">Créez votre compte gratuitement en quelques secondes.</p>
        </div>
        <div class="col-md-4 mb-4">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width: 80px; height: 80px; background: #f0fdf4;">
                <i class="bi bi-plus-circle-fill text-success" style="font-size: 2rem;"></i>
            </div>
            <h5 class="fw-bold">2. Créez un sondage</h5>
            <p class="text-muted">Définissez votre question, vos options et vos dates de validité.</p>
        </div>
        <div class="col-md-4 mb-4">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                 style="width: 80px; height: 80px; background: #fdf4ff;">
                <i class="bi bi-bar-chart-fill" style="font-size: 2rem; color: #7c3aed;"></i>
            </div>
            <h5 class="fw-bold">3. Consultez les résultats</h5>
            <p class="text-muted">Visualisez les résultats en temps réel sous forme de graphiques.</p>
        </div>
    </div>
</div>

@endsection