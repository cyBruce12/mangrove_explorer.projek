<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Species extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['code', 'scientific_name', 'common_name', 'family', 'description', 'photo_url', 'status'];

    public function pois() { return $this->hasMany(Poi::class); }
    public function knowledgeChunks() { return $this->hasMany(KnowledgeChunk::class); }
    public function scanLogs() { return $this->hasMany(ScanLog::class); }
}