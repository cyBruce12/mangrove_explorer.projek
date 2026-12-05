<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAchievement extends Model
{
    use HasFactory;

    // Karena tabel menggunakan composite primary key (user_id, achievement_id)
    protected $primaryKey = null;
    public $incrementing = false;
    protected $guarded = [];

    protected function casts(): array
    {
        return ['awarded_at' => 'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function achievement() { return $this->belongsTo(Achievement::class); }
    public function visitSession() { return $this->belongsTo(VisitSession::class); }
}