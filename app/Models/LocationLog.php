<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class LocationLog extends Model
{
    use HasFactory, HasSpatial;
    
    public $incrementing = true;
    protected $primaryKey = 'id';
    protected $keyType = 'int';

    protected $fillable = [
        'visit_session_id', 'client_uuid', 'location', 'accuracy_m', 
        'speed_mps', 'snapped_progress_m', 'recorded_at', 'received_at',
    ];

    protected function casts(): array
    {
        return [
            'location' => Point::class,
            'recorded_at' => 'datetime', 
            'received_at' => 'datetime',
        ];
    }
    public function visitSession() { return $this->belongsTo(VisitSession::class); }
}