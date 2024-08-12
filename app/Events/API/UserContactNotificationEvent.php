<?php

namespace App\Events\API;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserContactNotificationEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public object $data;
    public function __construct($data)
    {
        $this->data = $data;
    }

}
