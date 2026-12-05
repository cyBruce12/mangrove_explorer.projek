<?php

namespace App\Modules\Alert\Repositories;

use App\Models\Alert;
use App\Models\SosEvent;

class AlertRepository
{
    public function getOpenAlerts()
    {
        return Alert::with(['visitSession.user:id,name', 'assignedTo:id,name'])
            ->whereIn('status', ['open', 'acknowledged'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getOpenSos()
    {
        return SosEvent::with(['visitSession.user:id,name', 'visitSession.route:id,name'])
            ->whereIn('status', ['open', 'dispatched'])
            ->orderBy('received_at', 'desc')
            ->get();
    }

    public function findAlert(int $id): Alert
    {
        return Alert::findOrFail($id);
    }

    public function findSos(int $id): SosEvent
    {
        return SosEvent::findOrFail($id);
    }
}