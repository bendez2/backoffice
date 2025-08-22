<?php

namespace Port\Validators\Rules;

use Port\Validators\Rules\PaymentConditionsRules;

class AdditionalAgreementsRules
{
    public static function getRules(): array
    {
        return [
            'contractTariff' => ['required', 'array', ContractTariffRules::getRules()],
            'paymentConditions' => ['required', 'array', PaymentConditionsRules::getRules()],
            'services' => ['required', 'array', ServiceTypeRules::getRules()],
            'contractParameters' => ['required', 'array', ContractParametersRules::getRules()]
        ];
    }
}