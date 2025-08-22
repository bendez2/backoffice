<?php

namespace Port\Validators\Rules;

class ContractorRules
{
    /**
     * @return string[]
     */
    public static function getRules(): array
    {
        $arrayRules = array_merge(
            ContactPersonRules::getRules(),
            OrganizationRequisitesRules::getRules(),
            BankRequisitesRules::getRules(),
            ContractRules::getRules(),
            [
                'id' => 'nullable|string',
                'relationType' => 'required|string'
            ]
        );

        return $arrayRules;
    }
}