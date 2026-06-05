@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card mt-5">
            <div class="card-body p-5">

                <div class="text-center mb-4">
                    <i class="bi bi-person-plus-fill text-primary" style="font-size: 3rem;"></i>
                    <h2 class="fw-bold mt-2">Créer un compte</h2>
                    <p class="text-muted">Rejoignez UniVote gratuitement</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nom -->
                    <div class="mb-3">
                        <label for="nom" class="form-label fw-semibold">
                            <i class="bi bi-person"></i> Nom complet
                        </label>
                        <input type="text"
                               class="form-control form-control-lg @error('nom') is-invalid @enderror"
                               id="nom"
                               name="nom"
                               value="{{ old('nom') }}"
                               placeholder="Ex : Mariama Diallo"
                               required autofocus>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            <i class="bi bi-envelope"></i> Adresse email
                        </label>
                        <input type="email"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="exemple@email.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mot de passe -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            <i class="bi bi-lock"></i> Mot de passe
                        </label>
                        <input type="password"
                               class="form-control form-control-lg @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Minimum 8 caractères"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirmation mot de passe -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            <i class="bi bi-lock-fill"></i> Confirmer le mot de passe
                        </label>
                        <input type="password"
                               class="form-control form-control-lg"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Répétez le mot de passe"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-check-circle"></i> Créer mon compte
                    </button>
                </form>

                <hr class="my-4">

                <p class="text-center text-muted mb-0">
                    Déjà un compte ?
                    <a href="{{ route('login') }}" class="text-primary fw-semibold">Se connecter</a>
                </p>

            </div>
        </div>
    </div>
</div>
@endsection