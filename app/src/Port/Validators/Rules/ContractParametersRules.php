<?php

namespace Port\Validators\Rules;

class ContractParametersRules
{
    public static function getRules(): array
    {
        return [
            'number' => 'required|string',
            'dateCreated' => 'required|date',
            'dateStart' => 'required|date',
            'dateEnd' => 'required|date',
            'prolongation' => 'required|boolean'
        ];
    }
}