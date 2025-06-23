<?php

namespace App\Exceptions;

use Exception;

class GeneralException extends Exception
{
    /**
     * Indicates whether the exception message should be hidden.
     */
    public bool $dontHide = false;

    /**
     * Create a new GeneralException instance.
     * @param string $message
     * @param bool $dontHide
     */
    public function __construct(string $message, bool $dontHide = false)
    {
        parent::__construct($message);
        $this->dontHide = $dontHide;
    }
}
