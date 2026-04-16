<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'boat_id',
        'user_id',
        'title',
        'description',
        'status',
        'performed_at',
        'next_due_at',
    ];

    protected function casts(): array
    {
        return [
            'performed_at' => 'date',
            'next_due_at'  => 'date',
        ];
    }

    // ── Relations ────────────────────────────────────────────
    public function boat()
    {
        return $this->belongsTo(Boat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    // ── Helpers ──────────────────────────────────────────────
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'urgent'  => 'danger',
            'pending' => 'warning',
            default   => 'success',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'urgent'  => 'Urgent',
            'pending' => 'En attente',
            default   => 'Effectué',
        };
    }
}
