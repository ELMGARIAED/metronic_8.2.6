<?php

namespace App\Mail\API;

use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendForgetPasswordMailable extends Mailable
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
        return $this->view('emails.API.forget_password', ['data', $this->data])
            > $this->subject(GeneralSetting::query()->first()->name.' - '.api('Forget Password'));
    }
}
