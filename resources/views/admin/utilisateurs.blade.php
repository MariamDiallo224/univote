@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1">
            <i class="bi bi-people-fill text-primary"></i> Gestion des utilisateurs
        </h1>
        <p class="text-muted mb-0">{{ $users->total() }} utilisateur(s) inscrit(s)</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th class="text-center">Sondages</th>
                        <th class="text-center">Votes</th>
                        <th>Inscrit le</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="text-muted small">{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                     style="width:38px;height:38px;background:#eef2ff;color:#4f46e5;font-size:1rem;">
                                    {{ strtoupper(substr($user->nom, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ $user->nom }}</span>
                            </div>
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>
                            @if($user->isAdmin())
                                <span class="badge bg-danger px-3 py-2">
                                    <i class="bi bi-shield-fill"></i> Admin
                                </span>
                            @else
                                <span class="badge bg-secondary px-3 py-2">
                                    <i class="bi bi-person"></i> Utilisateur
                                </span>
                            @endif
                        </td>
                        <td class="text-center fw-bold">{{ $user->sondages_count }}</td>
                        <td class="text-center fw-bold">{{ $user->votes_count }}</td>
                        <td class="text-muted small">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>
                        <td class="text-center">
                            @if(!$user->isAdmin())
                                <form method="POST"
                                      action="{{ route('admin.utilisateurs.delete', $user) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Supprimer {{ addslashes($user->nom) }} et toutes ses données ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-4">
    {{ $users->links() }}
</div>

@endsection