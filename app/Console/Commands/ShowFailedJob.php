<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ShowFailedJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:failed-show {uuid}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show failed job by UUID';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $uuid = $this->argument('uuid');
        $failedJob = DB::table('failed_jobs')
            ->where('uuid', $uuid)
            ->first();

        if ($failedJob) {
            $this->info("Failed Job Details:");
            $this->line("UUID: " . $failedJob->uuid);
            $this->line("Connection: " . $failedJob->connection);
            $this->line("Queue: " . $failedJob->queue);
            $this->line("Payload: " . $failedJob->payload);
            $this->line("Exception: " . $failedJob->exception);
            $this->line("Failed At: " . $failedJob->failed_at);
        } else {
            $this->error("No failed job found with UUID: " . $uuid);
        }

        return self::SUCCESS;
    }
}
