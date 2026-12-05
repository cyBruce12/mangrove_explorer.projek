<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class Poi extends Model
{
    use HasFactory, SoftDeletes, HasSpatial;

    protected $fillable = [
        'code', 'name', 'description', 'location', 'radius_m', 
        'category', 'species_id', 'cover_url', 'status'
    ];

    protected function casts(): array
    {
        return [
            'location' => Point::class, // Cast spasial
            'radius_m' => 'decimal:2',
        ];
    }

    public function species() { return $this->belongsTo(Species::class); }
    public function media() { return $this->hasMany(PoiMedia::class)->orderBy('sort_order'); }
    public function routes() { return $this->belongsToMany(Route::class, 'route_pois')->withPivot('sequence', 'distance_from_start_m'); }
    public function poiVisits() { return $this->hasMany(PoiVisit::class); }
}