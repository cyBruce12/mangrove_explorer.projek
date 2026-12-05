<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QrCode extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'gate_id', 'poi_id', 'token_hash', 'plain_token', 'nonce', 
        'expires_at', 'is_active', 'used_at', 'used_by_user_id', 
        'used_by_session_id', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function gate() { return $this->belongsTo(Gate::class); }
    public function poi() { return $this->belongsTo(Poi::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function usedByUser() { return $this->belongsTo(User::class, 'used_by_user_id'); }
    public function usedBySession() { return $this->belongsTo(VisitSession::class, 'used_by_session_id'); }
}
