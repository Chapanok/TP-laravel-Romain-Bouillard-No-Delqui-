@extends('layouts.app')

@section('title', $maintenance->title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('maintenances.index') }}" class="text-muted text-decoration-none small">
            <i class="bi bi-arrow-left"></i> Entretiens
        </a>
        <h1 class="h3 mb-0 mt-1">{{ $maintenance->title }}</h1>
    </div>
    @if(auth()->user()->isAdmin() || auth()->id() === $maintenance->user_id)
        <div class="d-flex gap-2">
            <a href="{{ route('maintenances.edit', $maintenance) }}" class="btn btn-outline-secondary">
                <i class="bi bi-pencil me-1"></i> Modifier
            </a>
            <form action="{{ route('maintenances.destroy', $maintenance) }}" method="POST"
                  onsubmit="return confirm('Supprimer cette fiche ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i> Supprimer
                </button>
            </form>
        </div>
    @endif
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white"><h5 class="mb-0">Détails de l'intervention</h5></div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-4 text-muted">Bateau</dt>
                    <dd class="col-8">
                        <a href="{{ route('boats.show', $maintenance->boat) }}">
                            {{ $maintenance->boat->name }}
                        </a>
                        <span class="text-muted small">({{ $maintenance->boat->type }})</span>
                    </dd>

                    <dt class="col-4 text-muted">Moniteur</dt>
                    <dd class="col-8">{{ $maintenance->user->name }}</dd>

                    <dt class="col-4 text-muted">Date</dt>
                    <dd class="col-8">{{ $maintenance->performed_at->format('d/m/Y') }}</dd>

                    <dt class="col-4 text-muted">Prochaine révision</dt>
                    <dd class="col-8">
                        @if($maintenance->next_due_at)
                            <span class="{{ $maintenance->next_due_at->isPast() ? 'text-danger fw-semibold' : '' }}">
                                {{ $maintenance->next_due_at->format('d/m/Y') }}
                                @if($maintenance->next_due_at->isPast())
                                    <i class="bi bi-exclamation-triangle-fill ms-1"></i>
                                @endif
                            </span>
                        @else
                            <span class="text-muted">Non définie</span>
                        @endif
                    </dd>

                    <dt class="col-4 text-muted">Statut</dt>
                    <dd class="col-8">
                        <span class="badge bg-{{ $maintenance->statusBadgeClass() }} fs-6">
                            {{ $maintenance->statusLabel() }}
                        </span>
                    </dd>

                    <dt class="col-4 text-muted">Catégories</dt>
                    <dd class="col-8">
                        @forelse($maintenance->categories as $cat)
                            <span class="badge me-1" style="background-color: {{ $cat->color }}">
                                {{ $cat->name }}
                            </span>
                        @empty
                            <span class="text-muted">Aucune</span>
                        @endforelse
                    </dd>
                </dl>

                @if($maintenance->description)
                    <hr>
                    <h6 class="text-muted">Description</h6>
                    <p class="mb-0">{{ $maintenance->description }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white"><h5 class="mb-0">Métadonnées</h5></div>
            <div class="card-body">
                <p class="text-muted small mb-1">
                    <i class="bi bi-calendar-plus me-1"></i>
                    Créée le {{ $maintenance->created_at->format('d/m/Y à H:i') }}
                </p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-calendar-check me-1"></i>
                    Modifiée le {{ $maintenance->updated_at->format('d/m/Y à H:i') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
