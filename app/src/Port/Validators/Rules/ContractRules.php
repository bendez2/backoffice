<?php

namespace Port\Validators\Rules;


class ContractRules
{
    /**
     * @return array
     */
    public static function getRules(): array
    {
        return [
            'contracts' => 'nullable|array',
            'contracts.*.id' => 'nullable|string',

            'contracts.*.contractTariff' => 'required|array',
            'contracts.*.contractTariff.tariff' => 'required|array',
            'contracts.*.contractTariff.tariff.id' => 'required|string',

            'contracts.*.contractTariff.paymentType' => 'required|array',
            'contracts.*.contractTariff.paymentType.id' => 'required|string',

            'contracts.*.contractTariff.tariffConditions' => 'required|array',
            'contracts.*.contractTariff.tariffConditions.subscriptionFee' => 'nullable|numeric',
            'contracts.*.contractTariff.tariffConditions.preDrive' => 'nullable|numeric',
            'contracts.*.contractTariff.tariffConditions.postDrive' => 'nullable|numeric',
            'contracts.*.contractTariff.tariffConditions.preShift' => 'nullable|numeric',
            'contracts.*.contractTariff.tariffConditions.postShift' => 'nullable|numeric',
            'contracts.*.contractTariff.tariffConditions.employeeCount' => 'nullable|integer',
            'contracts.*.contractTariff.tariffConditions.employeeFee' => 'nullable|numeric',

            'contracts.*.contractTariff.services' => 'required|array',
            'contracts.*.contractTariff.services.*.name' => 'required|string',

            'contracts.*.paymentConditions' => 'required|array',
            'contracts.*.paymentConditions.paymentType' => 'required|array',
            'contracts.*.paymentConditions.paymentType.id' => 'required|string',
            'contracts.*.paymentConditions.postponementPeriod' => 'nullable|integer',
            'contracts.*.paymentConditions.isCreditLimit' => 'required|boolean',
            'contracts.*.paymentConditions.creditLimit' => 'nullable|numeric',

            'contracts.*.additionalAgreements' => 'nullable|array',
            'contracts.*.additionalAgreements.*.id' => 'nullable|string',

            'contracts.*.additionalAgreements.*.contractTariff' => 'required|array',

            'contracts.*.additionalAgreements.*.contractTariff.*.tariff' => 'required|array',
            'contracts.*.additionalAgreements.*.contractTariff.*.tariff.id' => 'required|string',

            'contracts.*.additionalAgreements.*.contractTariff.*.paymentType' => 'required|array',
            'contracts.*.additionalAgreements.*.contractTariff.*.paymentType.id' => 'required|string',
 
            'contracts.*.additionalAgreements.*.contractTariff.*.tariffConditions' => 'required|array',
            'contracts.*.additionalAgreements.*.contractTariff.*.tariffConditions.subscriptionFee' => 'nullable|numeric',
            'contracts.*.additionalAgreements.*.contractTariff.*.tariffConditions.preDrive' => 'nullable|numeric',
            'contracts.*.additionalAgreements.*.contractTariff.*.tariffConditions.postDrive' => 'nullable|numeric',
            'contracts.*.additionalAgreements.*.contractTariff.*.tariffConditions.preShift' => 'nullable|numeric',
            'contracts.*.additionalAgreements.*.contractTariff.*.tariffConditions.postShift' => 'nullable|numeric',
            'contracts.*.additionalAgreements.*.contractTariff.*.tariffConditions.employeeCount' => 'nullable|integer',
            'contracts.*.additionalAgreements.*.contractTariff.*.tariffConditions.employeeFee' => 'nullable|numeric',

            'contracts.*.additionalAgreements.*.paymentConditions' => 'required|array',
            'contracts.*.additionalAgreements.*.paymentConditions.*.paymentType' => 'required|array',
            'contracts.*.additionalAgreements.*.paymentConditions.*.paymentType.id' => 'required|string',
            'contracts.*.additionalAgreements.*.paymentConditions.*.postponementPeriod' => 'nullable|integer',
            'contracts.*.additionalAgreements.*.paymentConditions.*.isCreditLimit' => 'required|boolean',
            'contracts.*.additionalAgreements.*.paymentConditions.*.creditLimit' => 'nullable|numeric',

            'contracts.*.additionalAgreements.*.contractParameters' => 'required|array',
            'contracts.*.additionalAgreements.*.contractParameters.number' => 'required|string',
            'contracts.*.additionalAgreements.*.contractParameters.dateCreated' => 'required|date',
            'contracts.*.additionalAgreements.*.contractParameters.dateStart' => 'required|date',
            'contracts.*.additionalAgreements.*.contractParameters.dateEnd' => 'required|date',
            'contracts.*.additionalAgreements.*.contractParameters.prolongation' => 'required|boolean',

            'contracts.*.medicalAccreditation' => 'nullable|array',
            'contracts.*.medicalAccreditation.number' => 'required|string',
            'contracts.*.medicalAccreditation.issueDate' => 'required|date',
            'contracts.*.medicalAccreditation.issuer' => 'required|string',
            'contracts.*.medicalAccreditation.expiresAfter' => 'required|date',
            'contracts.*.medicalAccreditation.isUnlimited' => 'required|boolean',

            'contracts.*.contractParameters' => 'required|array',
            'contracts.*.contractParameters.number' => 'required|string',
            'contracts.*.contractParameters.dateCreated' => 'required|date',
            'contracts.*.contractParameters.dateStart' => 'required|date',
            'contracts.*.contractParameters.dateEnd' => 'required|date',
            'contracts.*.contractParameters.prolongation' => 'required|boolean',

            'contracts.*.firstAgreementParameters' => 'nullable|array',
            'contracts.*.firstAgreementParameters.number' => 'required_with:contracts.firstAgreementParameters|string',
            'contracts.*.firstAgreementParameters.dateCreated' => 'required_with:contracts.firstAgreementParameters|string',
            'contracts.*.firstAgreementParameters.dateStart' => 'required_with:contracts.firstAgreementParameters|string',
            'contracts.*.firstAgreementParameters.dateEnd' => 'required_with:contracts.firstAgreementParameters|string',
            'contracts.*.firstAgreementParameters.prolongation' => 'required_with:contracts.firstAgreementParameters|boolean',

            'contracts.*.bankRequisitesOrganization' => 'required|array',
            'contracts.*.bankRequisitesOrganization.name' => 'required|string',

            'contracts.*.bankRequisitesContractor' => 'required|array',
            'contracts.*.bankRequisitesContractor.bic' => 'required|string',
            'contracts.*.bankRequisitesContractor.corset' => 'required|string',
            'contracts.*.bankRequisitesContractor.bankAccount' => 'required|string',
            'contracts.*.bankRequisitesContractor.bankName' => 'required|string',
            'contracts.*.bankRequisitesContractor.name' => 'required|string',
            'contracts.*.bankRequisitesContractor.swiftCode' => 'required|string',
        ];
    }
}