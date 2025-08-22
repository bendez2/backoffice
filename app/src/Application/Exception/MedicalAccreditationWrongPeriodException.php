<?php

namespace Application\Exception;

use Exception;

class MedicalAccreditationWrongPeriodException extends Exception
{
    public function __construct(string $message = '', int $code = 500, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}