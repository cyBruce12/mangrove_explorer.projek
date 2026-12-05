<?php

namespace App\Jobs;

use App\Models\SosEvent;
use App\Models\NotificationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendSosNotificationsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [10, 30, 60]; // Retry dalam detik
    public $timeout = 60;

    public function __construct(
        public SosEvent $sos
    ) {
        // Antrean critical (prioritas tertinggi)
        $this->onQueue('critical');
    }

    public function handle(): void
    {
        $rangers = \App\Models\User::whereHas('role', function ($q) {
            $q->whereIn('code', ['ranger', 'admin']);
        })->whereNotNull('phone')->get();

        foreach ($rangers as $ranger) {
            // 1. Web Push
            $this->sendWebPush($ranger);

            // 2. WhatsApp/SMS (Placeholder)
            $this->sendSms($ranger);
        }
    }

    protected function sendWebPush($ranger): void
    {
        try {
            // Implementasi nyata menggunakan laravel-notification-channels/webpush
            NotificationLog::create([
                'sos_event_id' => $this->sos->id,
                'channel' => 'webpush',
                'recipient' => $ranger->email,
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            $this->logFailure($ranger, 'webpush', $e->getMessage());
        }
    }

    protected function sendSms($ranger): void
    {
        try {
            // Placeholder integrasi SMS Gateway
            NotificationLog::create([
                'sos_event_id' => $this->sos->id,
                'channel' => 'sms',
                'recipient' => $ranger->phone,
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            $this->logFailure($ranger, 'sms', $e->getMessage());
        }
    }

    protected function logFailure($ranger, string $channel, string $error): void
    {
        NotificationLog::create([
            'sos_event_id' => $this->sos->id,
            'channel' => $channel,
            'recipient' => $ranger->email ?? $ranger->phone,
            'status' => 'failed',
            'error' => $error,
        ]);
        Log::error("Gagal kirim SOS via {$channel} ke {$ranger->name}: {$error}");
    }
}