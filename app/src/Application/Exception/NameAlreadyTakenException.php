<?php

namespace Application\Exception;

use Exception;

class NameAlreadyTakenException extends Exception
{
    public function __construct(string $message = 'This name is already taken', int $code = 400, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}