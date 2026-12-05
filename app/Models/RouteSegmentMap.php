<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RouteSegmentMap extends Model
{
    use HasFactory;

    protected $table = 'route_segment_map';

    protected $fillable = ['route_id', 'route_segment_id', 'sequence', 'is_reverse'];

    protected function casts(): array
    {
        return ['is_reverse' => 'boolean'];
    }

    public function route() { return $this->belongsTo(Route::class); }
    public function segment() { return $this->belongsTo(RouteSegment::class, 'route_segment_id'); }
}