<?php

namespace App\Modules\Alert\Services;

use App\Models\Alert;
use App\Models\SosEvent;
use App\Modules\Alert\Repositories\AlertRepository;

class AlertService
{
    public function __construct(
        protected AlertRepository $repository
    ) {}

    /**
     * Ranger menerima alert (status: acknowledged).
     */
    public function acknowledge(Alert $alert, int $userId): Alert
    {
        $alert->update([
            'status' => 'acknowledged',
            'assigned_to' => $userId,
            'acknowledged_at' => now(),
        ]);
        return $alert;
    }

    /**
     * Menyelesaikan alert.
     */
    public function resolve(Alert $alert, int $userId, ?string $note = null): Alert
    {
        $alert->update([
            'status' => 'resolved',
            'resolved_by' => $userId,
            'resolved_at' => now(),
            'resolution_note' => $note,
        ]);
        return $alert;
    }

    /**
     * Ranger menerima SOS (status: dispatched).
     */
    public function dispatchSos(SosEvent $sos, int $userId): SosEvent
    {
        $sos->update([
            'status' => 'dispatched',
            'handled_by' => $userId,
        ]);
        
        // Update alert terkait juga
        if ($sos->alert) {
            $this->acknowledge($sos->alert, $userId);
        }

        return $sos;
    }

    /**
     * Menyelesaikan SOS.
     */
    public function resolveSos(SosEvent $sos, int $userId, ?string $note = null): SosEvent
    {
        $sos->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolution_note' => $note,
        ]);

        if ($sos->alert) {
            $this->resolve($sos->alert, $userId, $note);
        }

        return $sos;
    }
}