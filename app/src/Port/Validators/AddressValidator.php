<?php

namespace Port\Validators;

use Hyperf\Contract\TranslatorInterface;
use Hyperf\Di\Annotation\Inject;

class AddressValidator
{
    #[Inject]
    private TranslatorInterface $translator;

    public static function rules(): array
    {
        return [
            'addressFullName' => 'required|string',
            'postalCode' => 'nullable|string',
            'region' => 'nullable|string',
            'regionWithType' => 'nullable|string',
            'city' => 'nullable|string',
            'cityDistrict' => 'nullable|string',
            'cityDistrictWithType' => 'nullable|string',
            'streetWithType' => 'nullable|string',
            'streetTypeFull' => 'nullable|string',
            'street' => 'nullable|string',
            'house' => 'nullable|string',
            'houseTypeFull' => 'nullable|string',
            'blockTypeFull' => 'nullable|string',
            'block' => 'nullable|string'
        ];
    }

    public
    function authorize(): bool
    {
        return true;
    }

    public
    function attributes(): array
    {
        return $this->translator->trans('messages.status');
    }

    public
    function messages(): array
    {
        return $this->translator->trans('messages.validationError');
    }
}