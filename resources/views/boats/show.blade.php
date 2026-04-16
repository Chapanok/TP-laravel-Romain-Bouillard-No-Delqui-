@extends('layouts.app')

@section('title', $boat->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('boats.index') }}" class="text-muted text-decoration-none small">
            <i class="bi bi-arrow-left"></i> Bateaux
        </a>
        <h1 class="h3 mb-0 mt-1">
            <i class="bi bi-ship me-2"></i>{{ $boat->name }}
        </h1>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('boats.edit', $boat) }}" class="btn btn-outline-secondary">
            <i class="bi bi-pencil me-1"></i> Modifier
        </a>
    @endif
</div>

<div class="row g-4">
    {{-- Infos bateau --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-white"><h5 class="mb-0">Informations</h5></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Immatriculation</dt>
                    <dd class="col-7"><code>{{ $boat->registration_number }}</code></dd>
                    <dt class="col-5 text-muted">Type</dt>
                    <dd class="col-7">{{ $boat->type }}</dd>
                    <dt class="col-5 text-muted">Année</dt>
                    <dd class="col-7">{{ $boat->year ?? '—' }}</dd>
                    @if($boat->notes)
                        <dt class="col-5 text-muted">Notes</dt>
                        <dd class="col-7">{{ $boat->notes }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    {{-- Historique entretiens --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Historique des entretiens</h5>
                <a href="{{ route('maintenances.create') }}?boat_id={{ $boat->id }}"
                   class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Ajouter
                </a>
            </div>
            <div class="card-body p-0">
                @if($maintenances->isEmpty())
                    <p class="text-muted text-center py-4">Aucun entretien enregistré pour ce bateau.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Titre</th>
                                    <th>Moniteur</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($maintenances as $m)
                                <tr>
                                    <td>{{ $m->title }}</td>
                                    <td class="text-muted small">{{ $m->user->name }}</td>
                                    <td>{{ $m->performed_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $m->statusBadgeClass() }}">
                                            {{ $m->statusLabel() }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('maintenances.show', $m) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-3 py-2">{{ $maintenances->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
