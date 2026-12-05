<?php

namespace App\Listeners;

use App\Events\SosTriggered;
use App\Jobs\SendSosNotificationsJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendSosNotifications implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Nama antrean (sesuai arsitektur: critical)
     */
    public $queue = 'critical';

    /**
     * Handle event.
     */
    public function handle(SosTriggered $event): void
    {
        // Kirim job ke antrean critical untuk mengirim notifikasi
        // ke semua Ranger via Web Push, WhatsApp, SMS.
        SendSosNotificationsJob::dispatch($event->sos);
    }
}