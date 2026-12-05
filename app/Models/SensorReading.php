<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorReading extends Model
{
    use HasFactory;

    protected $fillable = ['sensor_id', 'metric', 'value', 'recorded_at'];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:3',
            'recorded_at' => 'datetime',
        ];
    }

    public function sensor() { return $this->belongsTo(Sensor::class); }
}