@extends('layouts.app')

@section('title', 'Entretiens')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">
        <i class="bi bi-tools me-2"></i>
        {{ auth()->user()->isAdmin() ? 'Tous les entretiens' : 'Mes entretiens' }}
    </h1>
    <a href="{{ route('maintenances.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nouvelle fiche
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($maintenances->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>
                Aucune fiche d'entretien.
                <a href="{{ route('maintenances.create') }}">Créer la première</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Titre</th>
                            <th>Bateau</th>
                            @if(auth()->user()->isAdmin())<th>Moniteur</th>@endif
                            <th>Catégories</th>
                            <th>Date</th>
                            <th>Prochaine révision</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($maintenances as $m)
                        <tr>
                            <td class="fw-semibold">{{ $m->title }}</td>
                            <td>
                                <a href="{{ route('boats.show', $m->boat) }}" class="text-decoration-none">
                                    {{ $m->boat->name }}
                                </a>
                            </td>
                            @if(auth()->user()->isAdmin())
                                <td class="text-muted small">{{ $m->user->name }}</td>
                            @endif
                            <td>
                                @foreach($m->categories as $cat)
                                    <span class="badge" style="background-color: {{ $cat->color }}">
                                        {{ $cat->name }}
                                    </span>
                                @endforeach
                            </td>
                            <td>{{ $m->performed_at->format('d/m/Y') }}</td>
                            <td>
                                @if($m->next_due_at)
                                    <span class="{{ $m->next_due_at->isPast() ? 'text-danger fw-semibold' : '' }}">
                                        {{ $m->next_due_at->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $m->statusBadgeClass() }}">
                                    {{ $m->statusLabel() }}
                                </span>
                            </td>
                            <td class="text-end">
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
@endsection
