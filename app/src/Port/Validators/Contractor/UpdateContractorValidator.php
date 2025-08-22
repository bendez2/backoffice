<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */

namespace Port\Validators\Contractor;

use Hyperf\Contract\TranslatorInterface;
use Hyperf\Di\Annotation\Inject;
use Hyperf\Validation\Request\FormRequest;

class UpdateContractorValidator extends FormRequest
{
    #[Inject]
    private TranslatorInterface $translator;

    public function rules(): array
    {
        return [
            'organization' => 'required|array',

            'organization.id' => 'required|string',

            'organization.contracts' => 'required|array',
            'organization.contracts.*.id' => 'nullable|string',
            'organization.contracts.*.contractor' => 'nullable|array',
            'organization.contracts.*.contractor.id' => 'nullable|string',
            'organization.contracts.*.contractTariff' => 'sometimes|nullable|array',
            'organization.contracts.*.contractTariff.tariff' => 'required_with:contracts.contractTariff|array',
            'organization.contracts.*.contractTariff.tariff.id' => 'required_with:contracts.contractTariff.tariff|string',
            'organization.contracts.*.contractTariff.paymentType' => 'required|array',
            'organization.contracts.*.contractTariff.paymentType.id' => 'required|string',
            'organization.contracts.*.contractTariff.tariffConditions' => 'required|array',
            'organization.contracts.*.contractTariff.tariffConditions.subscriptionFee' => 'nullable|numeric',
            'organization.contracts.*.contractTariff.tariffConditions.preDrive' => 'nullable|numeric',
            'organization.contracts.*.contractTariff.tariffConditions.postDrive' => 'nullable|numeric',
            'organization.contracts.*.contractTariff.tariffConditions.preShift' => 'nullable|numeric',
            'organization.contracts.*.contractTariff.tariffConditions.postShift' => 'nullable|numeric',
            'organization.contracts.*.contractTariff.tariffConditions.employeeCount' => 'nullable|integer',
            'organization.contracts.*.contractTariff.tariffConditions.employeeFee' => 'nullable|numeric',
            'organization.contracts.*.contractTariff.services' => 'required|array',
            'organization.contracts.*.services.*.name' => 'required|string',
            'organization.contracts.*.paymentConditions' => 'sometimes|required|array',
            'organization.contracts.*.paymentConditions.paymentType' => 'required|array',
            'organization.contracts.*.paymentConditions.paymentType.id' => 'required|string',
            'organization.contracts.*.paymentConditions.postponementPeriod' => 'nullable|integer',
            'organization.contracts.*.paymentConditions.isCreditLimit' => 'nullable|boolean',
            'organization.contracts.*.paymentConditions.creditLimit' => 'nullable|numeric',
            'organization.contracts.*.additionalAgreements' => 'nullable|array',
            'organization.contracts.*.additionalAgreements.*.id' => 'nullable|string',
            'organization.contracts.*.additionalAgreements.*.contractTariff' => 'sometimes|nullable|array',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariff' => 'required_with:contracts.additionalAgreements.contractTariff|array',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariff.id' => 'required_with:contracts.additionalAgreements.contractTariff.tariff|string',
            'organization.contracts.*.additionalAgreements.*.contractTariff.paymentType' => 'required|array',
            'organization.contracts.*.additionalAgreements.*.contractTariff.paymentType.id' => 'required|string',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariffConditions' => 'required|array',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariffConditions.subscriptionFee' => 'nullable|numeric',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariffConditions.preDrive' => 'nullable|numeric',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariffConditions.postDrive' => 'nullable|numeric',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariffConditions.preShift' => 'nullable|numeric',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariffConditions.postShift' => 'nullable|numeric',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariffConditions.employeeCount' => 'nullable|integer',
            'organization.contracts.*.additionalAgreements.*.contractTariff.tariffConditions.employeeFee' => 'nullable|numeric',
            'organization.contracts.*.additionalAgreements.*.contractTariff.services' => 'required|array',
            'organization.contracts.*.additionalAgreements.*.contractTariff.services.*.name' => 'required|string',
            'organization.contracts.*.additionalAgreements.*.paymentConditions' => 'sometimes|required|array',
            'organization.contracts.*.additionalAgreements.*.paymentConditions.paymentType' => 'required|array',
            'organization.contracts.*.additionalAgreements.*.paymentConditions.paymentType.id' => 'required|string',
            'organization.contracts.*.additionalAgreements.*.paymentConditions.postponementPeriod' => 'nullable|integer',
            'organization.contracts.*.additionalAgreements.*.paymentConditions.isCreditLimit' => 'nullable|boolean',
            'organization.contracts.*.additionalAgreements.*.paymentConditions.creditLimit' => 'nullable|numeric',
            'organization.contracts.*.additionalAgreements.*.contractParameters' => 'sometimes|required|array',
            'organization.contracts.*.additionalAgreements.*.contractParameters.number' => 'required|string',
            'organization.contracts.*.additionalAgreements.*.contractParameters.dateCreated' => 'required|string',
            'organization.contracts.*.additionalAgreements.*.contractParameters.dateStart' => 'required|string',
            'organization.contracts.*.additionalAgreements.*.contractParameters.dateEnd' => 'required|string',
            'organization.contracts.*.additionalAgreements.*.contractParameters.prolongation' => 'required|boolean',
            'organization.contracts.*.medicalAccreditation' => 'sometimes|required|array',
            'organization.contracts.*.medicalAccreditation.number' => 'sometimes|required|string',
            'organization.contracts.*.medicalAccreditation.issueDate' => 'sometimes|required|string',
            'organization.contracts.*.medicalAccreditation.issuer' => 'sometimes|required|string',
            'organization.contracts.*.medicalAccreditation.expiresAfter' => 'sometimes|required|string',
            'organization.contracts.*.medicalAccreditation.isUnlimited' => 'nullable|boolean',
            'organization.contracts.*.contractParameters' => 'sometimes|required|array',
            'organization.contracts.*.contractParameters.number' => 'required|string',
            'organization.contracts.*.contractParameters.dateCreated' => 'required|string',
            'organization.contracts.*.contractParameters.dateStart' => 'required|string',
            'organization.contracts.*.contractParameters.dateEnd' => 'required|string',
            'organization.contracts.*.contractParameters.prolongation' => 'required|boolean',
            'organization.contracts.*.firstAgreementParameters' => 'nullable|array',
            'organization.contracts.*.firstAgreementParameters.number' => 'required_with:organization.contracts.firstAgreementParameters|string',
            'organization.contracts.*.firstAgreementParameters.dateCreated' => 'required_with:organization.contracts.firstAgreementParameters|string',
            'organization.contracts.*.firstAgreementParameters.dateStart' => 'required_with:organization.contracts.firstAgreementParameters|string',
            'organization.contracts.*.firstAgreementParameters.dateEnd' => 'required_with:organization.contracts.firstAgreementParameters|string',
            'organization.contracts.*.firstAgreementParameters.prolongation' => 'required_with:organization.contracts.firstAgreementParameters|boolean',
            'organization.contracts.*.bankRequisitesOrganization' => 'sometimes|required|array',
            'organization.contracts.*.bankRequisitesOrganization.bankName' => 'required|string',
            'organization.contracts.*.bankRequisitesOrganization.name' => 'required|string',
            'organization.contracts.*.bankRequisitesOrganization.bic' => 'required|string',
            'organization.contracts.*.bankRequisitesOrganization.corset' => 'required|string',
            'organization.contracts.*.bankRequisitesOrganization.bankAccount' => 'required|string',
            'organization.contracts.*.bankRequisitesOrganization.swiftCode' => 'nullable|string',
            'organization.contracts.*.bankRequisitesContractor' => 'sometimes|required|array',
            'organization.contracts.*.bankRequisitesContractor.bankName' => 'required|string',
            'organization.contracts.*.bankRequisitesContractor.name' => 'required|string',
            'organization.contracts.*.bankRequisitesContractor.bic' => 'required|string',
            'organization.contracts.*.bankRequisitesContractor.corset' => 'required|string',
            'organization.contracts.*.bankRequisitesContractor.bankAccount' => 'required|string',
            'organization.contracts.*.bankRequisitesContractor.swiftCode' => 'nullable|string',

            'contractor' => 'required|array',
            'contractor.id' => 'required|string',

            'contractor.contractorType' => 'required|array',
            'contractor.contractorType.name' => 'required|string',

            'contractor.satilContract' => 'nullable|array',
            'contractor.satilContract.id' => 'nullable|string',

            'contractor.organizationRequisites' => 'required|array',
            'contractor.organizationRequisites.organizationType' => 'required|string',
            'contractor.organizationRequisites.inn' => 'required|string',
            'contractor.organizationRequisites.kpp' => 'nullable|string',
            'contractor.organizationRequisites.registrationCountry' => 'required|string',
            'contractor.organizationRequisites.organizationShortName' => 'required|string',
            'contractor.organizationRequisites.organizationFullName' => 'required|string',
            'contractor.organizationRequisites.ogrn' => 'nullable|string',
            'contractor.organizationRequisites.ogrnip' => 'nullable|string',
            'contractor.organizationRequisites.okved' => 'nullable|string',
            'contractor.organizationRequisites.okpo' => 'nullable|string',
            'contractor.organizationRequisites.oktmo' => 'nullable|string',
            'contractor.organizationRequisites.dateOfStateRegistration' => 'required|string',
            'contractor.organizationRequisites.generalDirector' => 'required|string',

            'contractor.organizationRequisites.legalAddress' => 'required|array',
            'contractor.organizationRequisites.legalAddress.addressFullName' => 'required|string',
            'contractor.organizationRequisites.legalAddress.postalCode' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.region' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.regionWithType' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.city' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.cityDistrict' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.cityDistrictWithType' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.streetWithType' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.streetTypeFull' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.street' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.house' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.houseTypeFull' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.blockTypeFull' => 'nullable|string',
            'contractor.organizationRequisites.legalAddress.block' => 'nullable|string',

            'contractor.organizationRequisites.postalAddress' => 'required|array',
            'contractor.organizationRequisites.postalAddress.addressFullName' => 'required|string',
            'contractor.organizationRequisites.postalAddress.postalCode' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.region' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.regionWithType' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.city' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.cityDistrict' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.cityDistrictWithType' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.streetWithType' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.streetTypeFull' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.street' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.house' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.houseTypeFull' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.blockTypeFull' => 'nullable|string',
            'contractor.organizationRequisites.postalAddress.block' => 'nullable|string',

            'contractor.bankRequisites' => 'nullable|array',
            'contractor.bankRequisites.*.bankName' => 'required|string',
            'contractor.bankRequisites.*.name' => 'required|string',
            'contractor.bankRequisites.*.bic' => 'required|string',
            'contractor.bankRequisites.*.corset' => 'required|string',
            'contractor.bankRequisites.*.bankAccount' => 'required|string',
            'contractor.bankRequisites.*.swiftCode' => 'nullable|string',

            'contractor.contactPerson' => 'required|array',
            'contractor.contactPerson.name' => 'required|string',
            'contractor.contactPerson.phone' => 'required|string',
            'contractor.contactPerson.email' => 'required|string',

            'contractor.administrator' => 'nullable|array',
            'contractor.administrator.name' => 'nullable|string',
            'contractor.administrator.phone' => 'nullable|string',
            'contractor.administrator.email' => 'nullable|string'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function attributes(): array
    {
        return $this->translator->trans('messages.organization');
    }

    public function messages(): array
    {
        return $this->translator->trans('messages.validationError');
    }
}
