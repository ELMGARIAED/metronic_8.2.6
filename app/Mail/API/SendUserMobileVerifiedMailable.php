<?php

namespace App\Mail\API;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendUserMobileVerifiedMailable extends Mailable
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
        return $this->view('emails.API.user_mobile_verified', ['data', $this->data])
            > $this->subject(api('Verify Mobile'));
    }
}
