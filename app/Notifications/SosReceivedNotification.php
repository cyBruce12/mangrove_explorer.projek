<?php

namespace App\Notifications;

use App\Models\SosEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class SosReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public SosEvent $sos
    ) {}

    /**
     * Kanal pengiriman (sesuai arsitektur: webpush, whatsapp, sms)
     */
    public function via($notifiable): array
    {
        return [
            WebPushChannel::class,
            // 'whatsapp', // Aktifkan jika sudah ada gateway
            // 'sms',      // Aktifkan jika sudah ada gateway
        ];
    }

    /**
     * Format untuk Web Push (PWA Ranger)
     */
    public function toWebPush($notifiable, $notification): WebPushMessage
    {
        return (new WebPushMessage)
            ->title('🚨 SOS DARURAT!')
            ->icon('/assets/icons/sos.png')
            ->body("{$this->sos->visitSession->user->name} membutuhkan bantuan di lokasi!")
            ->action('Buka Dasbor', '/admin/live-tracking')
            ->data(['sos_id' => $this->sos->id, 'url' => '/admin/sos']);
    }

    /**
     * Format untuk SMS (Placeholder)
     */
    public function toSms($notifiable)
    {
        return "SOS DARURAT: {$this->sos->visitSession->user->name} butuh bantuan. Cek dasbor segera.";
    }

    /**
     * Format untuk WhatsApp (Placeholder)
     */
    public function toWhatsapp($notifiable)
    {
        return [
            'to' => $notifiable->phone,
            'message' => "SOS DARURAT: {$this->sos->visitSession->user->name} membutuhkan bantuan.",
        ];
    }
}