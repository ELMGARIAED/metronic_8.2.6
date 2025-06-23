<?php

namespace App\Listeners\API;

use App\Events\API\UserMobileVerifiedEvent;
use App\Mail\API\SendUserMobileVerifiedMailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class UserMobileVerifiedListener implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(UserMobileVerifiedEvent $event): void
    {
        Mail::mailer('smtp')
            ->to($event->data->email)
            ->send(new SendUserMobileVerifiedMailable($event->data));
    }
}
