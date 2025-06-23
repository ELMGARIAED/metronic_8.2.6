<?php

namespace App\Mail\API;

use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendUserWelcomeMailable extends Mailable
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
        return $this->subject(api('Welcome to')." {$siteName} - ")
            ->view('emails.API.user_welcome', [
                'data' => $this->data,
            ]);
    }
}
