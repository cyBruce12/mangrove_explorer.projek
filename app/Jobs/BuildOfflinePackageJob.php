<?php

namespace App\Jobs;

use App\Modules\Package\Services\PackageBuildService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BuildOfflinePackageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 300;

    public function __construct(
        public ?int $routeId = null
    ) {
        // Antrean heavy (agar tidak mengganggu SOS)
        $this->onQueue('heavy');
    }

    public function handle(PackageBuildService $service): void
    {
        $service->build($this->routeId);
    }
}