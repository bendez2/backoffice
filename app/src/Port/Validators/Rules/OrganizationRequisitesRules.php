<?php

namespace Port\Validators\Rules;

class OrganizationRequisitesRules
{
    /**
     * @return string[]
     */
    public static function getRules(): array
    {
        return [
            'organizationRequisites' => 'required|array',
            'organizationRequisites.organizationType' => 'required|string',
            'organizationRequisites.inn' => 'required|string',
            'organizationRequisites.kpp' => 'nullable|string',
            'organizationRequisites.registrationCountry' => 'required|string',
            'organizationRequisites.organizationShortName' => 'required|string',
            'organizationRequisites.organizationFullName' => 'required|string',
            'organizationRequisites.ogrn' => 'nullable|string',
            'organizationRequisites.ogrnip' => 'nullable|string',
            'organizationRequisites.okved' => 'nullable|string',
            'organizationRequisites.okpo' => 'nullable|string',
            'organizationRequisites.oktmo' => 'nullable|string',
            'organizationRequisites.dateOfStateRegistration' => 'required|string',
            'organizationRequisites.generalDirector' => 'required|string',

            'organizationRequisites.legalAddress' => 'required|array',
            'organizationRequisites.legalAddress.addressFullName' => 'required|string',
            'organizationRequisites.legalAddress.postalCode' => 'nullable|string',
            'organizationRequisites.legalAddress.region' => 'nullable|string',
            'organizationRequisites.legalAddress.regionWithType' => 'nullable|string',
            'organizationRequisites.legalAddress.city' => 'nullable|string',
            'organizationRequisites.legalAddress.cityDistrict' => 'nullable|string',
            'organizationRequisites.legalAddress.cityDistrictWithType' => 'nullable|string',
            'organizationRequisites.legalAddress.streetWithType' => 'nullable|string',
            'organizationRequisites.legalAddress.streetTypeFull' => 'nullable|string',
            'organizationRequisites.legalAddress.street' => 'nullable|string',
            'organizationRequisites.legalAddress.house' => 'nullable|string',
            'organizationRequisites.legalAddress.houseTypeFull' => 'nullable|string',
            'organizationRequisites.legalAddress.blockTypeFull' => 'nullable|string',
            'organizationRequisites.legalAddress.block' => 'nullable|string',

            'organizationRequisites.postalAddress' => 'required|array',
            'organizationRequisites.postalAddress.addressFullName' => 'required|string',
            'organizationRequisites.postalAddress.postalCode' => 'nullable|string',
            'organizationRequisites.postalAddress.region' => 'nullable|string',
            'organizationRequisites.postalAddress.regionWithType' => 'nullable|string',
            'organizationRequisites.postalAddress.city' => 'nullable|string',
            'organizationRequisites.postalAddress.cityDistrict' => 'nullable|string',
            'organizationRequisites.postalAddress.cityDistrictWithType' => 'nullable|string',
            'organizationRequisites.postalAddress.streetWithType' => 'nullable|string',
            'organizationRequisites.postalAddress.streetTypeFull' => 'nullable|string',
            'organizationRequisites.postalAddress.street' => 'nullable|string',
            'organizationRequisites.postalAddress.house' => 'nullable|string',
            'organizationRequisites.postalAddress.houseTypeFull' => 'nullable|string',
            'organizationRequisites.postalAddress.blockTypeFull' => 'nullable|string',
            'organizationRequisites.postalAddress.block' => 'nullable|string'
        ];
    }
}