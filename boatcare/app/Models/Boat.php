<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Boat extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'registration_number',
        'type',
        'year',
        'notes',
    ];

    // ── Relations ────────────────────────────────────────────
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    // ── Helpers ──────────────────────────────────────────────
    public function lastMaintenance()
    {
        return $this->maintenances()->latest('performed_at')->first();
    }
}
