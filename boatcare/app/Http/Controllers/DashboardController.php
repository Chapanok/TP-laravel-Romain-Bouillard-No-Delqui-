<?php

namespace App\Http\Controllers;

use App\Models\Boat;
use App\Models\Maintenance;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalBoats = Boat::count();

        if ($user->isAdmin()) {
            $totalMaintenances  = Maintenance::count();
            $urgentMaintenances = Maintenance::where('status', 'urgent')->count();
            $recentMaintenances = Maintenance::with(['boat', 'user', 'categories'])
                ->latest('performed_at')
                ->take(5)
                ->get();
        } else {
            $totalMaintenances  = $user->maintenances()->count();
            $urgentMaintenances = $user->maintenances()->where('status', 'urgent')->count();
            $recentMaintenances = $user->maintenances()->with(['boat', 'categories'])
                ->latest('performed_at')
                ->take(5)
                ->get();
        }

        return view('dashboard', compact(
            'totalBoats',
            'totalMaintenances',
            'urgentMaintenances',
            'recentMaintenances'
        ));
    }
}
