<?php

namespace Port\Validators\Rules;

class OrganizationRules
{
    /**
     * @return string[]
     */
    public static function getRules(): array
    {
        return array_merge(
            OrganizationRequisitesRules::getRules(),
            ContactPersonRules::getRules(),
            BankRequisitesRules::getRules(),
            ContractorRules::getRules(),
        );
    }
}