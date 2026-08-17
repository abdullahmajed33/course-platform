<?php
namespace App\Jobs;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

// Send a welcome message in the background
class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    // Receive the registered user
    public function __construct(
        public User $user
    ) {
    }

    // Process the queued job
    public function handle(): void
    {
        // Simulate a slow email process
        sleep(10);

        // Write the result to the Laravel log
        logger("Welcome email sent to {$this->user->email}");
    }
}