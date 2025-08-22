<?php

namespace Port\Validators\Rules;

class TariffConditionsRules
{
    /**
     * @return string[]
     */
    public static function getRules(): array
    {
        return [
            'subscriptionFee' => 'nullable|numeric|',
            'preDrive' => 'nullable|numeric|',
            'postDrive' => 'nullable|numeric|',
            'preShift' => 'nullable|numeric|',
            'postShift' => 'nullable|numeric|',
            'employeeCount' => 'nullable|integer|',
            'employeeFee' => 'nullable|numeric|',
        ];
    }
}