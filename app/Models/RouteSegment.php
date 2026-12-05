<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class RouteSegment extends Model
{
    use HasFactory, HasSpatial;

    protected $fillable = [
        'from_node_id', 'to_node_id', 'geometry', 'length_m', 
        'surface', 'tidal_restricted', 'is_oneway'
    ];

    protected function casts(): array
    {
        return [
            // Cast kolom spasial menjadi objek LineString
            'geometry' => LineString::class,
            'tidal_restricted' => 'boolean',
            'is_oneway' => 'boolean',
            'length_m' => 'decimal:2',
        ];
    }

    public function fromNode() { return $this->belongsTo(RouteNode::class, 'from_node_id'); }
    public function toNode() { return $this->belongsTo(RouteNode::class, 'to_node_id'); }
    public function routeMaps() { return $this->hasMany(RouteSegmentMap::class); }
}