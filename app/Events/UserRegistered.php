<?php
namespace App\Events;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// Announce that a user has registered
class UserRegistered
{
    use Dispatchable;
    use SerializesModels;

    // Receive the registered user
    public function __construct(
        public User $user
    ) {
    }
}