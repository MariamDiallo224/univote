@extends('layouts.app')

@section('title', $sondage->titre)

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Tableau de bord</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('sondages.index') }}">Sondages</a>
                </li>
                <li class="breadcrumb-item active">{{ Str::limit($sondage->titre, 40) }}</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-body p-5">

                {{-- Header sondage --}}
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        @if($sondage->estActif())
                            <span class="badge-actif mb-2 d-inline-block">
                                <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Actif
                            </span>
                        @elseif($sondage->statut === 'clos')
                            <span class="badge-clos mb-2 d-inline-block">Clos</span>
                        @else
                            <span class="badge-brouillon mb-2 d-inline-block">Brouillon</span>
                        @endif
                        <h2 class="fw-bold mt-2">{{ $sondage->titre }}</h2>
                    </div>
                    <div class="text-end text-muted small">
                        <div><i class="bi bi-person"></i> {{ $sondage->user->nom }}</div>
                        <div><i class="bi bi-calendar"></i> Début : {{ $sondage->date_debut->format('d/m/Y H:i') }}</div>
                        <div><i class="bi bi-calendar-x"></i> Fin : {{ $sondage->date_fin->format('d/m/Y H:i') }}</div>
                    </div>
                </div>

                @if($sondage->description)
                    <p class="text-muted mb-4">{{ $sondage->description }}</p>
                @endif

                <hr>

                {{-- Question --}}
                <h4 class="fw-bold my-4">
                    <i class="bi bi-question-circle text-primary"></i>
                    {{ $sondage->question }}
                </h4>

                {{-- Déjà voté --}}
                @if($aVote)
                    <div class="alert alert-success d-flex align-items-center mb-4">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>
                            <strong>Vous avez déjà voté pour ce sondage.</strong>
                            Consultez les résultats pour voir les résultats en temps réel.
                        </div>
                    </div>
                    <a href="{{ route('votes.resultats', $sondage) }}"
                       class="btn btn-success btn-lg w-100">
                        <i class="bi bi-bar-chart"></i> Voir les résultats
                    </a>

                {{-- Sondage actif → formulaire de vote --}}
                @elseif($sondage->estActif())
                    <form method="POST" action="{{ route('votes.store', $sondage) }}">
                        @csrf
                        @error('option_id')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="mb-4">
                            @foreach($sondage->options as $option)
                            <div class="form-check mb-3">
                                <input class="form-check-input"
                                       type="radio"
                                       name="option_id"
                                       id="option{{ $option->id }}"
                                       value="{{ $option->id }}"
                                       required>
                                <label class="form-check-label fs-5 ms-2" for="option{{ $option->id }}">
                                    {{ $option->texte_option }}
                                </label>
                            </div>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100"
                                onclick="return confirm('Confirmer votre vote ? Cette action est irréversible.')">
                            <i class="bi bi-check2-circle"></i> Confirmer mon vote
                        </button>
                    </form>

                {{-- Sondage clos --}}
                @else
                    <div class="alert alert-secondary">
                        <i class="bi bi-lock-fill"></i>
                        Ce sondage est terminé. Vous pouvez consulter les résultats.
                    </div>
                    <a href="{{ route('votes.resultats', $sondage) }}"
                       class="btn btn-outline-primary btn-lg w-100">
                        <i class="bi bi-bar-chart"></i> Voir les résultats
                    </a>
                @endif

                {{-- Infos supplémentaires --}}
                <div class="mt-4 pt-4 border-top d-flex justify-content-between text-muted small">
                    <span>
                        <i class="bi bi-check2-circle text-success"></i>
                        {{ $sondage->totalVotes() }} vote(s) enregistré(s)
                    </span>
                    <span>
                        <i class="bi bi-list-check"></i>
                        {{ $sondage->options->count() }} option(s)
                    </span>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
