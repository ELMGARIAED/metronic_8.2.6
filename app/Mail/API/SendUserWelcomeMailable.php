<?php

namespace App\Mail\API;

use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendUserWelcomeMailable extends Mailable
{
    use Queueable, SerializesModels;
    public object $data;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return bool
     */
    public function build(): bool
    {
        return $this->view('emails.API.user_welcome', ['data', $this->data])
            > $this->subject(api('Welcome to').' '.GeneralSetting::query()->first()->name);
    }
}
