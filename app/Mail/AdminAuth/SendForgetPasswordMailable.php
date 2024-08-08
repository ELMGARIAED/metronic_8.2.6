<?php

namespace App\Mail\AdminAuth;

use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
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
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Send Forget Password Mailable',
        );
    }

    /**
     * Build the message.
     *
     * @return bool
     */
    public function build(): bool
    {
        return $this->view('emails.AdminAuth.forget_password', ['data', $this->data])
            > $this->subject(GeneralSetting::query()->first()->name.' - '.admin('Forget Password'));
    }
}
