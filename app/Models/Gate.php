<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class Gate extends Model
{
    use HasFactory, HasSpatial;
    protected $fillable = ['code', 'name', 'description', 'location', 'capacity_per_day', 'is_active'];

    protected function casts(): array
    {
        return ['location' => Point::class, 'is_active' => 'boolean'];
    }
    public function visitSessions() { return $this->hasMany(VisitSession::class); }
    public function qrCodes() { return $this->hasMany(QrCode::class); }
}