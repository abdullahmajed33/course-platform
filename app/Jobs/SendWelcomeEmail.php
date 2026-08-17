<?php
namespace App\Jobs;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

// Send a welcome message in the background
class SendWelcomeEmail implements ShouldQueue{
    use Queueable;

    // Try the job up to three times
    public int $tries = 3;

    // Wait five seconds between attempts
    public int $backoff = 5;

    // Receive the registered user
    public function __construct(
        public User $user
    ) {
    }

    // Process the queued job
    public function handle(): void{
    

        // Simulate a slow email process
        sleep(10);

        // Write the result to the Laravel log
        logger(
            "Welcome email sent to {$this->user->email}"
        );
    }

    // Run after the final attempt fails
    public function failed(Throwable $exception): void{
        // Log the final failure
        logger()->error(
            "Welcome email failed for "
            . $this->user->email
            . ": "
            . $exception->getMessage()
        );
    }
}