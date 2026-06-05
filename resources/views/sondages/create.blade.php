@extends('layouts.app')

@section('title', 'Créer un sondage')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="mb-4">
            <h1 class="fw-bold mb-1">
                <i class="bi bi-plus-circle text-primary"></i> Créer un sondage
            </h1>
            <p class="text-muted">Remplissez le formulaire pour créer votre sondage</p>
        </div>

        <div class="card">
            <div class="card-body p-5">
                <form method="POST" action="{{ route('sondages.store') }}">
                    @csrf

                    {{-- Titre --}}
                    <div class="mb-4">
                        <label for="titre" class="form-label fw-semibold">
                            <i class="bi bi-fonts"></i> Titre du sondage *
                        </label>
                        <input type="text"
                               class="form-control form-control-lg @error('titre') is-invalid @enderror"
                               id="titre" name="titre"
                               value="{{ old('titre') }}"
                               placeholder="Ex : Quel projet choisir pour cette année ?"
                               required>
                        @error('titre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">
                            <i class="bi bi-text-paragraph"></i> Description
                            <span class="text-muted fw-normal">(optionnelle)</span>
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description"
                                  rows="3"
                                  placeholder="Décrivez le contexte de votre sondage...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Question --}}
                    <div class="mb-4">
                        <label for="question" class="form-label fw-semibold">
                            <i class="bi bi-question-circle"></i> Question principale *
                        </label>
                        <textarea class="form-control form-control-lg @error('question') is-invalid @enderror"
                                  id="question" name="question"
                                  rows="2"
                                  placeholder="Ex : Quel thème préférez-vous pour le projet ?"
                                  required>{{ old('question') }}</textarea>
                        @error('question')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Options de réponse --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-list-check"></i> Options de réponse *
                            <span class="text-muted fw-normal">(minimum 2)</span>
                        </label>

                        @error('options')
                            <div class="alert alert-danger py-2">{{ $message }}</div>
                        @enderror

                        <div id="options-container">
                            <div class="input-group mb-2 option-item">
                                <span class="input-group-text bg-primary text-white">1</span>
                                <input type="text"
                                       class="form-control @error('options.0') is-invalid @enderror"
                                       name="options[]"
                                       value="{{ old('options.0') }}"
                                       placeholder="Option 1"
                                       required>
                                <button type="button" class="btn btn-outline-danger btn-remove-option" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                            <div class="input-group mb-2 option-item">
                                <span class="input-group-text bg-primary text-white">2</span>
                                <input type="text"
                                       class="form-control @error('options.1') is-invalid @enderror"
                                       name="options[]"
                                       value="{{ old('options.1') }}"
                                       placeholder="Option 2"
                                       required>
                                <button type="button" class="btn btn-outline-danger btn-remove-option" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>

                        <button type="button" id="btn-add-option" class="btn btn-outline-primary mt-2">
                            <i class="bi bi-plus-circle"></i> Ajouter une option
                        </button>
                    </div>

                    {{-- Dates --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="date_debut" class="form-label fw-semibold">
                                <i class="bi bi-calendar-check"></i> Date de début *
                            </label>
                            <input type="datetime-local"
                                   class="form-control form-control-lg @error('date_debut') is-invalid @enderror"
                                   id="date_debut" name="date_debut"
                                   value="{{ old('date_debut') }}"
                                   required>
                            @error('date_debut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="date_fin" class="form-label fw-semibold">
                                <i class="bi bi-calendar-x"></i> Date de fin *
                            </label>
                            <input type="datetime-local"
                                   class="form-control form-control-lg @error('date_fin') is-invalid @enderror"
                                   id="date_fin" name="date_fin"
                                   value="{{ old('date_fin') }}"
                                   required>
                            @error('date_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-check-circle"></i> Créer le sondage
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Compteur d'options
    let optionCount = 2;

    // Ajouter une option
    document.getElementById('btn-add-option').addEventListener('click', function() {
        optionCount++;
        const container = document.getElementById('options-container');
        const div = document.createElement('div');
        div.className = 'input-group mb-2 option-item';
        div.innerHTML = `
            <span class="input-group-text bg-primary text-white">${optionCount}</span>
            <input type="text" class="form-control" name="options[]"
                   placeholder="Option ${optionCount}" required>
            <button type="button" class="btn btn-outline-danger btn-remove-option">
                <i class="bi bi-trash"></i>
            </button>
        `;
        container.appendChild(div);
        updateRemoveButtons();
    });

    // Supprimer une option
    document.getElementById('options-container').addEventListener('click', function(e) {
        if (e.target.closest('.btn-remove-option')) {
            const item = e.target.closest('.option-item');
            item.remove();
            renumberOptions();
            updateRemoveButtons();
        }
    });

    // Renuméroter les options
    function renumberOptions() {
        optionCount = 0;
        document.querySelectorAll('.option-item').forEach(function(item) {
            optionCount++;
            item.querySelector('.input-group-text').textContent = optionCount;
            item.querySelector('input').placeholder = 'Option ' + optionCount;
        });
    }

    // Désactiver le bouton supprimer si moins de 3 options
    function updateRemoveButtons() {
        const items = document.querySelectorAll('.option-item');
        items.forEach(function(item) {
            const btn = item.querySelector('.btn-remove-option');
            btn.disabled = items.length <= 2;
        });
    }

    // Définir la date minimum (aujourd'hui)
    const now = new Date();
    const pad = n => n.toString().padStart(2, '0');
    const minDate = `${now.getFullYear()}-${pad(now.getMonth()+1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
    document.getElementById('date_debut').min = minDate;
    document.getElementById('date_fin').min = minDate;

    // Synchroniser date_fin avec date_debut
    document.getElementById('date_debut').addEventListener('change', function() {
        document.getElementById('date_fin').min = this.value;
    });
</script>

@endsection
