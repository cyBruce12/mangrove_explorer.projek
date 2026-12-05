<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'description', 'rule', 'icon_url'];

    protected function casts(): array
    {
        return ['rule' => 'array'];
    }

    public function users() { return $this->belongsToMany(User::class, 'user_achievements'); }
}