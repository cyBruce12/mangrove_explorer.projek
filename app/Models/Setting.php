<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'is_secret', 'updated_by'];

    protected function casts(): array
    {
        return [
            'value' => 'array', // Menggunakan JSON
            'is_secret' => 'boolean',
        ];
    }

    public function updatedBy() { return $this->belongsTo(User::class, 'updated_by'); }
}