<?php

namespace App\Events\AdminAuth;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ForgetPasswordEvent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public object $data;
    /**
     * Create a new event instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }
}
