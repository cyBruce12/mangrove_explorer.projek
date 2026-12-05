<?php

namespace App\Events;

use App\Models\VisitSession;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LocationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $visit;

    public function __construct(VisitSession $visit)
    {
        $this->visit = $visit;
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('live')];
    }

    public function broadcastAs(): string
    {
        return 'LocationUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'visit_uuid' => $this->visit->uuid,
            'user_name' => $this->visit->user->name,
            'lat' => $this->visit->last_position?->latitude,
            'lng' => $this->visit->last_position?->longitude,
            'status' => $this->visit->status,
            'last_seen_at' => $this->visit->last_seen_at?->toIso8601String(),
        ];
    }
}