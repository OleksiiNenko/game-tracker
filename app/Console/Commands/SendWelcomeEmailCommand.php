<?php

namespace App\Console\Commands;

use App\Jobs\SendWelcomeEmail;
use App\Models\User;
use Illuminate\Console\Command;

class SendWelcomeEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-welcome {userId}';
    protected $description = 'Send mail to user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::findOrFail($this->argument('userId'));

        SendWelcomeEmail::dispatch($user->email)
            ->onQueue('emails')      // отдельная очередь
            ->delay(now()->addSeconds(3));

        $this->info('Email sent to ' . $user->email);

        return self::SUCCESS;
    }
}
