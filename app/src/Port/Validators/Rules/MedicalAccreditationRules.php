<?php

namespace Port\Validators\Rules;

class MedicalAccreditationRules
{
    public static function getRules(): array
    {
        return [
            'number' => 'required|string',
            'issueDate' => 'required|date',
            'issuer' => 'required|string',
            'expiresAfter' => 'required|date',
            'isUnlimited' => 'required|boolean'
        ];
    }
}