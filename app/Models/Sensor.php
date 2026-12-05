<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class Sensor extends Model
{
    use HasFactory, HasSpatial;

    protected $fillable = ['code', 'type', 'location'];

    protected function casts(): array
    {
        return ['location' => Point::class];
    }

    public function readings() { return $this->hasMany(SensorReading::class); }
}