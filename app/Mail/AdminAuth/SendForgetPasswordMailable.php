<?php

namespace App\Mail\AdminAuth;

use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendForgetPasswordMailable extends Mailable
{
    use Queueable, SerializesModels;
    public function __construct(public readonly object $data) {}

    /**
     * Build the message.
     */
    public function build(): static
    {
        $siteName = GeneralSetting::query()->value('name') ?? 'App';
        return $this->subject("{$siteName} - " . admin('Forget Password'))
            ->view('emails.AdminAuth.forget_password', [
                'data' => $this->data,
            ]);
    }
}
