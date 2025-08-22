<?php

namespace Port\Validators\Rules;

class TariffRules
{
    /**
     * @return string[]
     */
    public static function getRules(): array
    {
        return [
            'id' => 'required|string'
        ];
    }
}