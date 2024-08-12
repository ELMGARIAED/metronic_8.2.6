<?php

namespace App\Listeners\API;

use App\Events\API\ForgetPasswordEvent;
use App\Mail\API\SendForgetPasswordMailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class ForgetPasswordListener implements ShouldQueue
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
    public function handle(ForgetPasswordEvent $event): void
    {
        Mail::mailer('smtp')->to($event->data->email)->send(new SendForgetPasswordMailable($event->data));
    }
}
