<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoiVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_session_id', 'poi_id', 'client_uuid', 'method', 'visited_at',
    ];

    protected function casts(): array
    {
        return ['visited_at' => 'datetime'];
    }

    public function visitSession() { return $this->belongsTo(VisitSession::class); }
    public function poi() { return $this->belongsTo(Poi::class); }
}