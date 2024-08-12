<?php

namespace App\Listeners\AdminAuth;

use App\Events\AdminAuth\ForgetPasswordEvent;
use App\Mail\AdminAuth\SendForgetPasswordMailable;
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
