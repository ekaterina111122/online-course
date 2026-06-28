<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateExpiredSubscriptions extends Command
{
    protected $signature = 'subscriptions:update-expired';
    protected $description = 'Update expired subscriptions status to expired';

    public function handle()
    {
        $updated = Subscription::where('status', 'active')
            ->where('expires_at', '<', Carbon::now())
            ->update(['status' => 'expired']);

        $this->info("Обновлено {$updated} просроченных подписок.");
        
        return Command::SUCCESS;
    }
}