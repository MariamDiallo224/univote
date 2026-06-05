@extends('layouts.app')

@section('title', 'Résultats — ' . $sondage->titre)

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Tableau de bord</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('sondages.index') }}">Sondages</a>
                </li>
                <li class="breadcrumb-item active">Résultats</li>
            </ol>
        </nav>

        {{-- Header --}}
        <div class="card mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        @if($sondage->estActif())
                            <span class="badge-actif mb-2 d-inline-block">
                                <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> En cours
                            </span>
                        @else
                            <span class="badge-clos mb-2 d-inline-block">Terminé</span>
                        @endif
                        <h2 class="fw-bold mt-2">{{ $sondage->titre }}</h2>
                        <p class="text-muted mb-0">{{ $sondage->question }}</p>
                    </div>
                    <div class="text-end">
                        <div class="display-6 fw-bold text-primary">{{ $totalVotes }}</div>
                        <small class="text-muted">vote(s) au total</small>
                    </div>
                </div>

                <div class="mt-3 d-flex gap-4 text-muted small">
                    <span><i class="bi bi-person"></i> {{ $sondage->user->nom }}</span>
                    <span><i class="bi bi-calendar"></i> {{ $sondage->date_debut->format('d/m/Y') }}</span>
                    <span><i class="bi bi-calendar-x"></i> {{ $sondage->date_fin->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>

        @if($totalVotes === 0)
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 fs-5">Aucun vote enregistré pour le moment.</p>
                    @if($sondage->estActif() && !$aVote)
                        <a href="{{ route('sondages.show', $sondage) }}" class="btn btn-primary">
                            <i class="bi bi-hand-index"></i> Soyez le premier à voter !
                        </a>
                    @endif
                </div>
            </div>
        @else

        <div class="row mb-4">
            {{-- Graphique en barres --}}
            <div class="col-lg-7 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-transparent fw-semibold">
                        <i class="bi bi-bar-chart-fill text-primary"></i> Graphique en barres
                    </div>
                    <div class="card-body p-4">
                        <canvas id="barChart" height="250"></canvas>
                    </div>
                </div>
            </div>

            {{-- Graphique en camembert --}}
            <div class="col-lg-5 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-transparent fw-semibold">
                        <i class="bi bi-pie-chart-fill text-primary"></i> Répartition
                    </div>
                    <div class="card-body p-4 d-flex align-items-center justify-content-center">
                        <canvas id="pieChart" height="250"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tableau des résultats --}}
        <div class="card mb-4">
            <div class="card-header bg-transparent fw-semibold">
                <i class="bi bi-table text-primary"></i> Détail des résultats
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Option</th>
                                <th class="text-center">Votes</th>
                                <th>Pourcentage</th>
                                <th style="width: 40%;">Progression</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $maxVotes = max($data); @endphp
                            @foreach($sondage->options as $index => $option)
                            <tr @if($option->nombreVotes() === $maxVotes && $maxVotes > 0) class="table-success" @endif>
                                <td class="fw-semibold py-3">
                                    @if($option->nombreVotes() === $maxVotes && $maxVotes > 0)
                                        <i class="bi bi-trophy-fill text-warning me-1"></i>
                                    @endif
                                    {{ $option->texte_option }}
                                </td>
                                <td class="text-center fw-bold">{{ $option->nombreVotes() }}</td>
                                <td class="fw-bold" style="color: {{ $couleurs[$index % count($couleurs)] }}">
                                    {{ $pourcentages[$index] }}%
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px; border-radius: 10px;">
                                        <div class="progress-bar"
                                             role="progressbar"
                                             style="width: {{ $pourcentages[$index] }}%;
                                                    background-color: {{ $couleurs[$index % count($couleurs)] }};
                                                    border-radius: 10px;"
                                             aria-valuenow="{{ $pourcentages[$index] }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @endif

        {{-- Boutons d'action --}}
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('sondages.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Retour aux sondages
            </a>
            @if($sondage->estActif() && !$aVote)
                <a href="{{ route('sondages.show', $sondage) }}" class="btn btn-primary">
                    <i class="bi bi-hand-index"></i> Voter maintenant
                </a>
            @endif
            @if(auth()->id() === $sondage->user_id || auth()->user()->isAdmin())
                <form method="POST"
                      action="{{ route('sondages.destroy', $sondage) }}"
                      class="d-inline"
                      onsubmit="return confirm('Supprimer ce sondage et tous ses votes ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash"></i> Supprimer
                    </button>
                </form>
            @endif
        </div>

    </div>
</div>

@if($totalVotes > 0)
<script>
    const labels     = @json($labels);
    const data       = @json($data);
    const couleurs   = @json(array_slice($couleurs, 0, count($labels)));

    // Graphique en barres
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nombre de votes',
                data: data,
                backgroundColor: couleurs,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? ((context.raw / total) * 100).toFixed(1) : 0;
                            return ` ${context.raw} vote(s) — ${pct}%`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    // Graphique camembert
    new Chart(document.getElementById('pieChart'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: couleurs,
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 15, font: { size: 12 } }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? ((context.raw / total) * 100).toFixed(1) : 0;
                            return ` ${context.label} : ${context.raw} vote(s) — ${pct}%`;
                        }
                    }
                }
            }
        }
    });
</script>
@endif

@endsection