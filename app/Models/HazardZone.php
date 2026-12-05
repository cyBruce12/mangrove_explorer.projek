<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class HazardZone extends Model
{
    use HasFactory, HasSpatial;

    protected $fillable = ['code', 'name', 'description', 'geometry', 'type', 'severity', 'is_active'];

    protected function casts(): array
    {
        return [
            'geometry' => Polygon::class, // Cast spasial
            'is_active' => 'boolean',
        ];
    }

    public function advisories() { return $this->hasMany(Advisory::class); }
}