<?php

namespace App\Modules\Research\Controllers;

use App\Modules\Research\Requests\ExportRequest;
use App\Modules\Research\Services\ExportService;
use App\Traits\ApiResponse;
use Illuminate\Routing\Controller;
use App\Models\ResearchExport;

class ExportController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ExportService $service
    ) {}

    public function store(ExportRequest $request)
    {
        $export = $this->service->requestExport(auth()->id(), $request->validated());
        return $this->success([
            'id' => $export->id,
            'status' => $export->status,
        ], ['message' => 'Permintaan ekspor sedang diproses.'], 202);
    }

    public function show(int $id)
    {
        $export = ResearchExport::where('requested_by', auth()->id())->findOrFail($id);
        return $this->success([
            'id' => $export->id,
            'type' => $export->type,
            'format' => $export->format,
            'status' => $export->status,
            'file_path' => $export->file_path,
            'expires_at' => $export->expires_at?->toIso8601String(),
        ]);
    }
}