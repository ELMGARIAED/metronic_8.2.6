<?php

namespace App\Listeners\API;

use App\Events\API\UserContactNotificationEvent;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserContactNotificationListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(UserContactNotificationEvent $event): void
    {
       // handle
    }
}
