<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_session_id', 'assigned_to', 'type', 'severity', 'status',
        'title', 'message', 'context', 'acknowledged_at', 'resolved_at',
        'resolved_by', 'resolution_note',
    ];

    protected function casts(): array
    {
        return [
            'context' => 'array',
            'acknowledged_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function visitSession() { return $this->belongsTo(VisitSession::class); }
    public function assignedTo() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function resolvedBy() { return $this->belongsTo(User::class, 'resolved_by'); }
    public function sosEvents() { return $this->hasMany(SosEvent::class); }
}