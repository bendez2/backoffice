<?php

namespace Port\Validators\Rules;

class BankRequisitesRules
{
    public static function getRules(): array
    {
        return [
            'bankRequisites' => 'nullable|array',
            'bankRequisites.*.bic' => 'required|string',
            'bankRequisites.*.corset' => 'required|string',
            'bankRequisites.*.bankAccount' => 'required|string',
            'bankRequisites.*.bankName' => 'required|string',
            'bankRequisites.*.name' => 'required|string',
            'bankRequisites.*.swiftCode' => 'required|string',
        ];
    }
}