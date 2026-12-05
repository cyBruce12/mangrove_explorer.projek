<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advisory extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'severity', 'title', 'body', 'route_id', 'hazard_zone_id',
        'starts_at', 'ends_at', 'is_active', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function route() { return $this->belongsTo(Route::class); }
    public function hazardZone() { return $this->belongsTo(HazardZone::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}