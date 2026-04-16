@extends('layouts.app')

@section('title', 'Bateaux')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0"><i class="bi bi-ship me-2"></i>Bateaux</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('boats.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Ajouter un bateau
        </a>
    @endif
</div>

<div class="card">
    <div class="card-body p-0">
        @if($boats->isEmpty())
            <p class="text-muted text-center py-5">Aucun bateau enregistré.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>Immatriculation</th>
                            <th>Type</th>
                            <th>Année</th>
                            <th>Entretiens</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($boats as $boat)
                        <tr>
                            <td class="fw-semibold">{{ $boat->name }}</td>
                            <td><code>{{ $boat->registration_number }}</code></td>
                            <td>{{ $boat->type }}</td>
                            <td>{{ $boat->year ?? '—' }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $boat->maintenances_count }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('boats.show', $boat) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('boats.edit', $boat) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('boats.destroy', $boat) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Supprimer ce bateau ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-3 py-2">{{ $boats->links() }}</div>
        @endif
    </div>
</div>
@endsection
