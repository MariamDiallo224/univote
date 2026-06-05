@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        <h1 class="fw-bold mb-4">
            <i class="bi bi-person-circle text-primary"></i> Mon profil
        </h1>

        {{-- Informations personnelles --}}
        <div class="card mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="fw-semibold mb-0">
                    <i class="bi bi-person text-primary"></i> Informations personnelles
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="nom" class="form-label fw-semibold">Nom complet</label>
                        <input type="text"
                               class="form-control form-control-lg @error('nom') is-invalid @enderror"
                               id="nom" name="nom"
                               value="{{ old('nom', auth()->user()->nom) }}"
                               required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Adresse email</label>
                        <input type="email"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               id="email" name="email"
                               value="{{ old('email', auth()->user()->email) }}"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>

        {{-- Changer mot de passe --}}
        <div class="card mb-4">
            <div class="card-header bg-transparent py-3">
                <h5 class="fw-semibold mb-0">
                    <i class="bi bi-lock text-warning"></i> Changer le mot de passe
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">
                            Mot de passe actuel
                        </label>
                        <input type="password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               id="current_password"
                               name="current_password">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label fw-semibold">
                            Nouveau mot de passe
                        </label>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="new_password"
                               name="password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            Confirmer le nouveau mot de passe
                        </label>
                        <input type="password"
                               class="form-control"
                               id="password_confirmation"
                               name="password_confirmation">
                    </div>

                    <button type="submit" class="btn btn-warning px-4">
                        <i class="bi bi-lock-fill"></i> Changer le mot de passe
                    </button>
                </form>
            </div>
        </div>

        {{-- Supprimer le compte --}}
        <div class="card border-danger">
            <div class="card-header bg-transparent py-3">
                <h5 class="fw-semibold mb-0 text-danger">
                    <i class="bi bi-exclamation-triangle"></i> Zone dangereuse
                </h5>
            </div>
            <div class="card-body p-4">
                <p class="text-muted mb-3">
                    La suppression de votre compte est irréversible.
                    Toutes vos données seront définitivement effacées.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')">
                    @csrf
                    @method('DELETE')
                    <div class="mb-3">
                        <label for="delete_password" class="form-label fw-semibold">
                            Confirmez avec votre mot de passe
                        </label>
                        <input type="password"
                               class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                               id="delete_password"
                               name="password"
                               placeholder="Votre mot de passe actuel">
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-trash"></i> Supprimer mon compte
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection