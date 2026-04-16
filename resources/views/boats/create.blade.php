@extends('layouts.app')

@section('title', 'Ajouter un bateau')

@section('content')
<div class="mb-4">
    <a href="{{ route('boats.index') }}" class="text-muted text-decoration-none small">
        <i class="bi bi-arrow-left"></i> Bateaux
    </a>
    <h1 class="h3 mb-0 mt-1">Ajouter un bateau</h1>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('boats.store') }}" method="POST">
            @csrf
            @include('boats._form')
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i> Enregistrer
                </button>
                <a href="{{ route('boats.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
