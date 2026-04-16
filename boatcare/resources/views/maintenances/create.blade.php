@extends('layouts.app')

@section('title', 'Nouvelle fiche d\'entretien')

@section('content')
<div class="mb-4">
    <a href="{{ route('maintenances.index') }}" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left"></i> Entretiens
    </a>
    <h1 class="h3 mb-0 mt-1">Nouvelle fiche d'entretien</h1>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form action="{{ route('maintenances.store') }}" method="POST">
            @csrf
            @include('maintenances._form')
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Enregistrer
                </button>
                <a href="{{ route('maintenances.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
