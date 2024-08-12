<?php

namespace App\Listeners\API;

use App\Events\API\UserWelcomeEvent;
use App\Mail\API\SendUserWelcomeMailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class UserWelcomeListener implements ShouldQueue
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
    public function handle(UserWelcomeEvent $event): void
    {
        Mail::mailer('smtp')->to($event->data->email)->send(new SendUserWelcomeMailable($event->data));
    }
}
