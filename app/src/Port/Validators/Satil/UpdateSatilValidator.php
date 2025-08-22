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

namespace Port\Validators\Satil;

use Hyperf\Contract\TranslatorInterface;
use Hyperf\Di\Annotation\Inject;
use Hyperf\Validation\Request\FormRequest;

class UpdateSatilValidator extends FormRequest
{
    #[Inject]
    private TranslatorInterface $translator;

    public function rules(): array
    {
        return [
            'id' => 'required|string',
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
            'organizationRequisites.postalAddress.block' => 'nullable|string',

            'bankRequisites' => 'nullable|array',
            'bankRequisites.*.bankName' => 'required|string',
            'bankRequisites.*.name' => 'required|string',
            'bankRequisites.*.bic' => 'required|string',
            'bankRequisites.*.corset' => 'required|string',
            'bankRequisites.*.bankAccount' => 'required|string',
            'bankRequisites.*.swiftCode' => 'nullable|string',

            'contactPerson' => 'required|array',
            'contactPerson.name' => 'required|string',
            'contactPerson.phone' => 'required|string',
            'contactPerson.email' => 'required|string'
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
