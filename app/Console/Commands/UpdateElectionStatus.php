<?php

namespace App\Console\Commands;

use App\Models\Election;
use Illuminate\Console\Command;
use Carbon\Carbon;

class UpdateElectionStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'elections:update-status';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Automatically update election statuses based on current time (Upcoming -> Active -> Closed)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();
        $updatedCount = 0;

        // Update to Active: start_date <= now < end_date
        $activeCount = Election::where('start_date', '<=', $now)
            ->where('end_date', '>', $now)
            ->where('status', '!=', 'Active')
            ->update(['status' => 'Active']);
        $updatedCount += $activeCount;

        // Update to Closed: now >= end_date
        $closedCount = Election::where('end_date', '<=', $now)
            ->where('status', '!=', 'Closed')
            ->update(['status' => 'Closed']);
        $updatedCount += $closedCount;

        // Update to Upcoming: now < start_date
        $upcomingCount = Election::where('start_date', '>', $now)
            ->where('status', '!=', 'Upcoming')
            ->update(['status' => 'Upcoming']);
        $updatedCount += $upcomingCount;

        $this->info("Election statuses updated successfully. Total updates: $updatedCount");
        
        if ($updatedCount > 0) {
            $this->line("  - $activeCount election(s) transitioned to Active");
            $this->line("  - $closedCount election(s) transitioned to Closed");
            $this->line("  - $upcomingCount election(s) transitioned to Upcoming");
        } else {
            $this->line('No elections needed status updates.');
        }

        return Command::SUCCESS;
    }
}
