<?php

namespace App\Events;

use App\Models\SosEvent;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SosTriggered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $sos;

    public function __construct(SosEvent $sos)
    {
        $this->sos = $sos;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('live'),
            new PrivateChannel('visit.' . $this->sos->visitSession->uuid),
        ];
    }

    public function broadcastAs(): string
    {
        return 'SosTriggered';
    }

    public function broadcastWith(): array
    {
        return [
            'sos_id' => $this->sos->id,
            'visit_uuid' => $this->sos->visitSession->uuid,
            'user_name' => $this->sos->visitSession->user->name,
            'category' => $this->sos->category,
            'status' => $this->sos->status,
            'location' => [
                'lat' => $this->sos->location?->latitude,
                'lng' => $this->sos->location?->longitude,
            ],
            'triggered_at' => $this->sos->triggered_at?->toIso8601String(),
        ];
    }
}