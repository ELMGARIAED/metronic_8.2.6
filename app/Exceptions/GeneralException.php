<?php

namespace App\Exceptions;
use Exception;

class GeneralException extends Exception
{
    /**
     * message.
     *
     * @var string
     */
    public $message;

    /**
     * dontHide.
     *
     * @var bool
     */
    public bool $dontHide;

    /**
     * Constructor function.
     *
     * @param string $message
     * @param bool   $dontHide
     */
    public function __construct(string $message, $dontHide = false)
    {
        $this->message = $message;
        $this->dontHide = $dontHide;
    }
}
