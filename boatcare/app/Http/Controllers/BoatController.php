<?php

namespace App\Http\Controllers;

use App\Models\Boat;
use App\Http\Requests\StoreBoatRequest;
use App\Http\Requests\UpdateBoatRequest;

class BoatController extends Controller
{
    public function index()
    {
        $boats = Boat::withCount('maintenances')
            ->orderBy('name')
            ->paginate(10);

        return view('boats.index', compact('boats'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('boats.create');
    }

    public function store(StoreBoatRequest $request)
    {
        Boat::create($request->validated());

        return redirect()
            ->route('boats.index')
            ->with('success', 'Bateau ajouté avec succès.');
    }

    public function show(Boat $boat)
    {
        $maintenances = $boat->maintenances()
            ->with(['user', 'categories'])
            ->latest('performed_at')
            ->paginate(10);

        return view('boats.show', compact('boat', 'maintenances'));
    }

    public function edit(Boat $boat)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('boats.edit', compact('boat'));
    }

    public function update(UpdateBoatRequest $request, Boat $boat)
    {
        $boat->update($request->validated());

        return redirect()
            ->route('boats.show', $boat)
            ->with('success', 'Bateau mis à jour avec succès.');
    }

    public function destroy(Boat $boat)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $boat->delete();

        return redirect()
            ->route('boats.index')
            ->with('success', 'Bateau supprimé.');
    }
}
