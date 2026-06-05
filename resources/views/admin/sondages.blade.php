@extends('layouts.app')

@section('title', 'Gestion des sondages')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">
            <i class="bi bi-bar-chart-fill text-success"></i> Sondages
        </h1>
        <p class="text-muted">{{ $sondages->total() ?? 0 }} sondage(s)</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        Retour
    </a>
</div>

<div class="card">
    <div class="card-body p-0">

        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Titre</th>
                    <th>Créateur</th>
                    <th class="text-center">Options</th>
                    <th class="text-center">Votes</th>
                    <th>Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($sondages as $sondage)
                <tr>
                    <td class="fw-semibold">{{ $sondage->titre }}</td>
                    <td>{{ $sondage->user->nom ?? 'N/A' }}</td>
                    <td class="text-center">{{ $sondage->options_count ?? 0 }}</td>
                    <td class="text-center">{{ $sondage->votes_count ?? 0 }}</td>
                    <td class="text-muted small">{{ $sondage->created_at->format('d/m/Y') }}</td>

                    <td class="text-center">

                        <a href="{{ route('sondages.edit', $sondage) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form method="POST"
                              action="{{ route('sondages.destroy', $sondage) }}"
                              class="d-inline"
                              onsubmit="return confirm('Supprimer ce sondage ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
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

<div class="mt-3 d-flex justify-content-center">
    {{ $sondages->links() }}
</div>

@endsection