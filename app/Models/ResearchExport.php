<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchExport extends Model
{
    use HasFactory;

    protected $fillable = [
        'requested_by', 'type', 'format', 'filters', 
        'status', 'file_path', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'expires_at' => 'datetime',
        ];
    }

    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
}