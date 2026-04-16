<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'color',
    ];

    // ── Relations ────────────────────────────────────────────
    public function maintenances()
    {
        return $this->belongsToMany(Maintenance::class);
    }
}
