<?php

namespace App\Listeners\API;

use App\Events\API\UserEmailVerifiedEvent;
use App\Mail\API\SendUserEmailVerifiedMailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class UserEmailVerifiedListener implements ShouldQueue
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
    public function handle(UserEmailVerifiedEvent $event): void
    {
        Mail::mailer('smtp')->to($event->data->email)->send(new SendUserEmailVerifiedMailable($event->data));
    }
}
