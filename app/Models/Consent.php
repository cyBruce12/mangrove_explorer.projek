<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consent extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'type', 'version', 'granted', 'granted_at', 'revoked_at', 'ip_hash'];

    protected function casts(): array
    {
        return ['granted' => 'boolean', 'granted_at' => 'datetime', 'revoked_at' => 'datetime'];
    }
    public function user() { return $this->belongsTo(User::class); }
}