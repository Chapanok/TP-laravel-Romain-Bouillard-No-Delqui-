@extends('layouts.app')

@section('title', 'Modifier ' . $boat->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('boats.show', $boat) }}" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left"></i> {{ $boat->name }}
    </a>
    <h1 class="h3 mb-0 mt-1">Modifier le bateau</h1>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('boats.update', $boat) }}" method="POST">
            @csrf @method('PUT')
            @include('boats._form')
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Mettre à jour
                </button>
                <a href="{{ route('boats.show', $boat) }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
