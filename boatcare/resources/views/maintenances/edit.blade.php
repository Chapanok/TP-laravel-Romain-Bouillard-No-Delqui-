@extends('layouts.app')

@section('title', 'Modifier — ' . $maintenance->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('maintenances.show', $maintenance) }}" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left"></i> {{ $maintenance->title }}
    </a>
    <h1 class="h3 mb-0 mt-1">Modifier la fiche</h1>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form action="{{ route('maintenances.update', $maintenance) }}" method="POST">
            @csrf @method('PUT')
            @include('maintenances._form')
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('maintenances.show', $maintenance) }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
