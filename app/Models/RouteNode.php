<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class RouteNode extends Model
{
    use HasFactory, HasSpatial;

    protected $fillable = ['code', 'location', 'kind'];

    protected function casts(): array
    {
        return [
            // Cast kolom spasial menjadi objek Point
            'location' => Point::class,
        ];
    }

    public function fromSegments() { return $this->hasMany(RouteSegment::class, 'from_node_id'); }
    public function toSegments() { return $this->hasMany(RouteSegment::class, 'to_node_id'); }
}