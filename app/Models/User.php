<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'uuid', 'role_id', 'visit_purpose_id', 'name', 'email', 'phone', 
        'password', 'origin_city', 'organization', 'group_members', 'status', 'last_login_at',
    ];

    protected $hidden = [
        'password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'group_members' => 'array',
        ];
    }

    // Auto-generate UUID saat membuat user baru
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

    // Relasi
    public function role() { return $this->belongsTo(Role::class); }
    public function visitPurpose() { return $this->belongsTo(VisitPurpose::class); }
    public function visitSessions() { return $this->hasMany(VisitSession::class); }
    public function consents() { return $this->hasMany(Consent::class); }
    public function achievements() { return $this->belongsToMany(Achievement::class, 'user_achievements')->withPivot('visit_session_id', 'awarded_at'); }
    public function passkeys() { return $this->hasMany(Passkey::class); }
}