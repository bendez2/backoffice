<?php

namespace Port\Validators\Rules;

class ContractTariffRules
{
    /**
     * @return array
     */
    public static function getRules(): array
    {
        return [
            'tariff' => ['required', 'array', TariffRules::getRules()],
            'tariffConditions' => ['required', 'array', TariffConditionsRules::getRules()],
            'service' => ['required', 'array', ServiceTypeRules::getRules()],
        ];
    }
}