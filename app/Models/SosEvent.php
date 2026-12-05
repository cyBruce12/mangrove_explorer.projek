<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class SosEvent extends Model
{
    use HasFactory, HasSpatial;

    protected $fillable = [
        'visit_session_id', 'alert_id', 'client_uuid', 'location', 
        'accuracy_m', 'category', 'message', 'status', 'triggered_at', 
        'received_at', 'handled_by', 'resolution_note', 'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'location' => Point::class,
            'triggered_at' => 'datetime',
            'received_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function visitSession() { return $this->belongsTo(VisitSession::class); }
    public function alert() { return $this->belongsTo(Alert::class); }
    public function handledBy() { return $this->belongsTo(User::class, 'handled_by'); }
}