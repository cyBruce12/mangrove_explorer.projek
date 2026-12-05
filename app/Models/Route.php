<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Route extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'description', 'category', 'difficulty', 
        'distance_m', 'est_minutes', 'max_duration_min', 'cover_url', 'gallery_images',
        'status', 'version', 'created_by'
    ];

    protected function casts(): array
    {
        return [
            'distance_m' => 'integer',
            'est_minutes' => 'integer',
            'version' => 'integer',
            'gallery_images' => 'array',
        ];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function segments() { return $this->hasMany(RouteSegmentMap::class); }
    public function pois() { return $this->belongsToMany(Poi::class, 'route_pois')->withPivot('sequence', 'distance_from_start_m')->orderBy('route_pois.sequence'); }
    public function offlinePackages() { return $this->hasMany(OfflinePackage::class); }
    public function visitSessions() { return $this->hasMany(VisitSession::class); }
}