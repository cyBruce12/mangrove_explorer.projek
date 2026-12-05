<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoiMedia extends Model
{
    use HasFactory;

    protected $fillable = ['poi_id', 'type', 'url', 'caption', 'sort_order', 'size_bytes', 'mime_type'];

    public function poi() { return $this->belongsTo(Poi::class); }
}