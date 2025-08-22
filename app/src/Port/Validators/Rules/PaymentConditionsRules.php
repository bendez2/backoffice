<?php

namespace Port\Validators\Rules;

class PaymentConditionsRules
{
    /**
     * @return string[]
     */
    public static function getRules(): array
    {
        return [
            'paymentType' => 'required|array',
            'paymentType.id' => 'required|string',
            'postponementPeriod' => 'nullable|integer',
            'isCreditLimit' => 'nullable|boolean',
            'creditLimit' => 'nullable|numeric'
        ];
    }
}