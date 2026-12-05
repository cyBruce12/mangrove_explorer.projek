<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoutePoi extends Model
{
    use HasFactory;

    protected $fillable = ['route_id', 'poi_id', 'sequence', 'distance_from_start_m'];

    protected function casts(): array
    {
        return ['distance_from_start_m' => 'decimal:2'];
    }

    public function route() { return $this->belongsTo(Route::class); }
    public function poi() { return $this->belongsTo(Poi::class); }
}