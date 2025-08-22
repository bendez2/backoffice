<?php

namespace Port\Validators;

use Hyperf\Contract\TranslatorInterface;
use Hyperf\Di\Annotation\Inject;

class ContactPersonValidator
{
    #[Inject]
    private TranslatorInterface $translator;

    public static function rules(): array
    {
        return [
            'name' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|string',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function attributes(): array
    {
        return $this->translator->trans('messages.status');
    }

    public function messages(): array
    {
        return $this->translator->trans('messages.validationError');
    }
}