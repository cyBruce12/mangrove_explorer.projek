<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfflinePackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_id', 'version', 'file_path', 'size_bytes', 
        'sha256', 'manifest', 'status', 'built_at',
    ];

    protected function casts(): array
    {
        return [
            'manifest' => 'array',
            'built_at' => 'datetime',
            'size_bytes' => 'integer',
        ];
    }

    public function route() { return $this->belongsTo(Route::class); }
}