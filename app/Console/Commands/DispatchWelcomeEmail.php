<?php

namespace App\Console\Commands;

use App\Jobs\SendWelcomeEmail;
use App\Models\User;
use Illuminate\Console\Command;

class DispatchWelcomeEmail extends Command
{
    // Define the command name
    protected $signature = 'welcome:dispatch';

    // Describe the command
    protected $description =
        'Dispatch the welcome email job directly';

    // Dispatch the job directly
    public function handle(): int
    {
        // Get the first user
        $user = User::first();

        // Stop if no user exists
        if (!$user) {
            $this->error('No user found.');

            return self::FAILURE;
        }

        // Dispatch the job directly
        SendWelcomeEmail::dispatch($user);

        // Show a success message
        $this->info(
            'Welcome email job dispatched directly.'
        );

        return self::SUCCESS;
    }
}