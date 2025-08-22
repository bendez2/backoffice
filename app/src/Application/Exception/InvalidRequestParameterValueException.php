<?php

namespace Application\Exception;

use Exception;

class InvalidRequestParameterValueException extends \Exception
{
    public function __construct(string $message = 'Invalid exception', int $code = 400, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}