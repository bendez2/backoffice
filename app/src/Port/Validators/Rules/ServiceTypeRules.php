<?php

namespace Port\Validators\Rules;

class ServiceTypeRules
{
    /**
     * @return array
     */
    public static function getRules(): array
    {
        return [
            'name' => 'required|string',
            'title' => 'required|string'
        ];
    }
}