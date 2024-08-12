<?php

namespace App\Listeners\API;

use App\Events\API\UserContactNotificationEvent;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserContactNotificationListener implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserContactNotificationEvent $event): void
    {
        //handle

    }
}
