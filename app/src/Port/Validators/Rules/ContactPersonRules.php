<?php

namespace Port\Validators\Rules;

class ContactPersonRules
{
    public static function getRules(): array
    {
        return [
            'contactPerson' => 'required|array',
            'contactPerson.name' => 'required|string',
            'contactPerson.phone' => 'required|string',
            'contactPerson.email' => 'required|string',
        ];
    }
}