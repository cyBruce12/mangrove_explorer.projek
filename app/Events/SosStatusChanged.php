<?php

namespace App\Events;

use App\Models\SosEvent;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SosStatusChanged implements ShouldBroadcast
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
            new PrivateChannel('visit.' . $this->sos->visitSession->uuid),
            new PrivateChannel('live'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'SosStatusChanged';
    }

    public function broadcastWith(): array
    {
        return [
            'sos_id' => $this->sos->id,
            'status' => $this->sos->status,
            'message' => 'Bantuan sedang menuju lokasi Anda.' . ($this->sos->status === 'resolved' ? ' Anda sudah aman.' : ''),
            'resolved_at' => $this->sos->resolved_at?->toIso8601String(),
        ];
    }
}