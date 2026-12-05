<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'stat_date', 'route_id', 'total_visits', 
        'total_distance_m', 'total_duration_min',
    ];

    protected function casts(): array
    {
        return ['stat_date' => 'date'];
    }

    public function route() { return $this->belongsTo(Route::class); }
}