<?php
namespace App\Listeners;
use App\Events\UserRegistered;
use App\Jobs\SendWelcomeEmail;

// Dispatch the welcome email job after registration
class SendWelcomeNotification
{
    // Handle the registration event
    public function handle(
        UserRegistered $event
    ): void {
        // Add the welcome email job to the queue
        SendWelcomeEmail::dispatch(
            $event->user
        );
    }
}