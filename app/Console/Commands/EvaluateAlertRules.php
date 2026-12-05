<?php

namespace App\Console\Commands;

use App\Modules\Alert\Services\AlertRuleService;
use Illuminate\Console\Command;

class EvaluateAlertRules extends Command
{
    protected $signature = 'alerts:evaluate';
    protected $description = 'Evaluasi aturan alert (idle, overdue, off-route)';

    public function handle(AlertRuleService $service): int
    {
        $count = $service->evaluate();
        $this->info("Evaluasi selesai. {$count} alert baru dibuat.");
        return Command::SUCCESS;
    }
}