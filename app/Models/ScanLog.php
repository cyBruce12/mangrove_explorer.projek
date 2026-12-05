<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_session_id', 'image_url', 'species_id', 
        'confidence', 'source', 'client_uuid',
    ];

    protected function casts(): array
    {
        return ['confidence' => 'decimal:3'];
    }

    public function visitSession() { return $this->belongsTo(VisitSession::class); }
    public function species() { return $this->belongsTo(Species::class); }
}