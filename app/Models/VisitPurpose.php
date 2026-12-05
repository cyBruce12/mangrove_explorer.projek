<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitPurpose extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'name', 'route_category', 'sort_order', 'is_active'];
    public function users() { return $this->hasMany(User::class); }
}