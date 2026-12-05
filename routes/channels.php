<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\VisitSession;

// Channel untuk Ranger & Admin (Live Peta)
Broadcast::channel('private-live', function ($user) {
    return $user->role->code === 'ranger' || in_array($user->role->code, ['admin', 'super_admin']);
});

// Channel untuk Pengunjung (Status SOS)
Broadcast::channel('private-visit.{uuid}', function ($user, $uuid) {
    $visit = VisitSession::where('uuid', $uuid)->first();
    return $visit && $visit->user_id === $user->id;
});