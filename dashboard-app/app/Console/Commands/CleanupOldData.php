<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Alert;
use App\Models\SigninLog;
use App\Models\EmailThreat;
use App\Models\FirewallEvent;
use Carbon\Carbon;

class CleanupOldData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleans up raw event data older than 90 days to comply with data retention policies.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting data retention cleanup job...');
        $cutoffDate = Carbon::now()->subDays(90);

        $tables = [
            Alert::class,
            SigninLog::class,
            EmailThreat::class,
            FirewallEvent::class,
        ];

        foreach ($tables as $model) {
            $deletedCount = $model::where('created_at', '<', $cutoffDate)->delete();
            $this->info("Deleted {$deletedCount} old records from " . class_basename($model) . ".");
        }

        $this->info('Data cleanup completed successfully.');
    }
}
