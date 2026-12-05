<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class VisitSession extends Model
{
    use HasFactory, HasUuids, HasSpatial;

    protected $fillable = [
        'uuid', 'user_id', 'gate_id', 'route_id', 'visit_purpose_id', 'status', 'package_version', 
        'party_size', 'group_members', 'checked_in_at', 'started_at', 'ended_at', 'checkout_warning_at',
        'checkout_warning_message', 'distance_m', 'last_position', 'last_seen_at', 'device_info',
    ];

    protected function casts(): array
    {
        return [
            'last_position' => Point::class,
            'checked_in_at' => 'datetime',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'checkout_warning_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'device_info' => 'array',
            'group_members' => 'array',
        ];
    }

    /**
     * Memberitahu Laravel bahwa UUID ada di kolom 'uuid', bukan 'id'.
     * HARUS PUBLIC (jangan protected).
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Menghitung urutan sesi jalur pengunjung pada hari yang sama
     * (Misal: Sesi Jalur 1, Jalur 2, dst)
     */
    public function getDayRouteSequenceAttribute(): int
    {
        if (!$this->user_id || !$this->checked_in_at) {
            return 1;
        }

        return static::where('user_id', $this->user_id)
            ->whereDate('checked_in_at', $this->checked_in_at->toDateString())
            ->where('checked_in_at', '<=', $this->checked_in_at)
            ->count();
    }

    public function user() { return $this->belongsTo(User::class); }
    public function gate() { return $this->belongsTo(Gate::class); }
    public function route() { return $this->belongsTo(Route::class); }
    public function visitPurpose() { return $this->belongsTo(VisitPurpose::class); }
    public function locationLogs() { return $this->hasMany(LocationLog::class); }
    public function poiVisits() { return $this->hasMany(PoiVisit::class); }
    public function alerts() { return $this->hasMany(Alert::class); }
    public function sosEvents() { return $this->hasMany(SosEvent::class); }
}