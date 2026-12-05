<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_session_id', 'user_id', 'question', 'answer', 
        'source_chunk_ids', 'tokens_in', 'tokens_out', 'latency_ms', 'rating',
    ];

    protected function casts(): array
    {
        return ['source_chunk_ids' => 'array'];
    }

    public function visitSession() { return $this->belongsTo(VisitSession::class); }
    public function user() { return $this->belongsTo(User::class); }
}