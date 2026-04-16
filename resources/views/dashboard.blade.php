@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0"><i class="bi bi-speedometer2 me-2"></i>Tableau de bord</h1>
    <a href="{{ route('maintenances.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nouvelle fiche
    </a>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-1 fw-bold">{{ $totalBoats }}</div>
                    <div class="opacity-75">Bateaux</div>
                </div>
                <i class="bi bi-ship fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-1 fw-bold">{{ $totalMaintenances }}</div>
                    <div class="opacity-75">{{ auth()->user()->isAdmin() ? 'Total entretiens' : 'Mes entretiens' }}</div>
                </div>
                <i class="bi bi-tools fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fs-1 fw-bold">{{ $urgentMaintenances }}</div>
                    <div class="opacity-75">Interventions urgentes</div>
                </div>
                <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

{{-- Dernières fiches --}}
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Dernières fiches d'entretien</h5>
        <a href="{{ route('maintenances.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
    </div>
    <div class="card-body p-0">
        @if($recentMaintenances->isEmpty())
            <p class="text-muted text-center py-4">Aucune fiche pour l'instant.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Bateau</th>
                            @if(auth()->user()->isAdmin())<th>Moniteur</th>@endif
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentMaintenances as $m)
                        <tr>
                            <td>
                                <a href="{{ route('maintenances.show', $m) }}" class="text-decoration-none fw-semibold">
                                    {{ $m->title }}
                                </a>
                            </td>
                            <td>{{ $m->boat->name }}</td>
                            @if(auth()->user()->isAdmin())
                                <td>{{ $m->user->name }}</td>
                            @endif
                            <td>{{ $m->performed_at->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $m->statusBadgeClass() }}">
                                    {{ $m->statusLabel() }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
