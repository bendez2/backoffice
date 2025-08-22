<?php

namespace Domain\Exception;

use Exception;

class DomainException extends Exception
{
    public function __construct(string $message = 'Error creating entity', int $code = 500, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}