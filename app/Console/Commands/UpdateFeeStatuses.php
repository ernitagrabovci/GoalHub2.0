<?php

namespace App\Console\Commands;

use App\Services\FeeService;
use Illuminate\Console\Command;

class UpdateFeeStatuses extends Command
{
    protected $signature   = 'fees:update-statuses';
    protected $description = 'Update overdue fee statuses and send notifications to players and parents';

    public function handle(FeeService $feeService): void
    {
        $feeService->updateStatuses();
        $this->info('Fee statuses updated and notifications sent.');
    }
}
