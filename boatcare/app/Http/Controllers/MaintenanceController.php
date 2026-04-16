<?php

namespace App\Http\Controllers;

use App\Models\Boat;
use App\Models\Category;
use App\Models\Maintenance;
use App\Http\Requests\StoreMaintenanceRequest;
use App\Http\Requests\UpdateMaintenanceRequest;

class MaintenanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = Maintenance::with(['boat', 'user', 'categories'])
            ->latest('performed_at');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $maintenances = $query->paginate(12);

        return view('maintenances.index', compact('maintenances'));
    }

    public function create()
    {
        $boats      = Boat::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('maintenances.create', compact('boats', 'categories'));
    }

    public function store(StoreMaintenanceRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $maintenance = Maintenance::create($data);
        $maintenance->categories()->sync($request->input('categories', []));

        return redirect()
            ->route('maintenances.show', $maintenance)
            ->with('success', 'Fiche d\'entretien créée avec succès.');
    }

    public function show(Maintenance $maintenance)
    {
        $maintenance->load(['boat', 'user', 'categories']);

        return view('maintenances.show', compact('maintenance'));
    }

    public function edit(Maintenance $maintenance)
    {
        abort_unless(
            auth()->user()->isAdmin() || auth()->id() === $maintenance->user_id,
            403,
            'Vous ne pouvez modifier que vos propres fiches.'
        );

        $boats      = Boat::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('maintenances.edit', compact('maintenance', 'boats', 'categories'));
    }

    public function update(UpdateMaintenanceRequest $request, Maintenance $maintenance)
    {
        $maintenance->update($request->validated());
        $maintenance->categories()->sync($request->input('categories', []));

        return redirect()
            ->route('maintenances.show', $maintenance)
            ->with('success', 'Fiche d\'entretien mise à jour.');
    }

    public function destroy(Maintenance $maintenance)
    {
        abort_unless(
            auth()->user()->isAdmin() || auth()->id() === $maintenance->user_id,
            403
        );

        $maintenance->delete();

        return redirect()
            ->route('maintenances.index')
            ->with('success', 'Fiche d\'entretien supprimée.');
    }
}
