<?php

namespace App\Modules\Research\Services;

use App\Models\ResearchExport;
use App\Jobs\ExportJob;

class ExportService
{
    public function requestExport(int $userId, array $data): ResearchExport
    {
        $export = ResearchExport::create([
            'requested_by' => $userId,
            'type' => $data['type'],
            'format' => $data['format'],
            'filters' => $data['filters'] ?? null,
            'status' => 'queued',
        ]);

        // Dispatch ke antrean heavy
        ExportJob::dispatch($export);

        return $export;
    }
}