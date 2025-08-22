<?php

namespace Port\Validators\Organization;

use Hyperf\Contract\TranslatorInterface;
use Hyperf\Di\Annotation\Inject;
use Hyperf\Validation\Request\FormRequest;

class GetOrganizationByInnKppValidator extends FormRequest
{
    #[Inject]
    private TranslatorInterface $translator;

    public function rules(): array
    {
        return [
            'inn' => 'required|string',
            'kpp' => 'required|string',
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