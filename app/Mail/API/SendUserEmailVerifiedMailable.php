<?php

namespace App\Mail\API;

use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendUserEmailVerifiedMailable extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly object $data)
    {
    }

    /**
     * Build the message.
     */
    public function build(): static
    {
        $siteName = GeneralSetting::query()->value('name') ?? 'App';
        return $this->subject("{$siteName} - " . api('Verify Email'))
            ->view('emails.API.user_email_verified', [
                'data' => $this->data,
            ]);
    }
}
