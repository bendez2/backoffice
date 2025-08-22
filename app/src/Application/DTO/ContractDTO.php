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

namespace Application\DTO;

use Exception;
use Application\DTO\MetaDTO;
use Common\Constants\DocumentState;
use Domain\ValueObjects\DocumentState\DocumentStateFactory;

class ContractDTO
{
    public function __construct(
        public readonly ?string $contractorId = null,
        public readonly ?ContractTariffDTO $contractTariff,
        public readonly ?PaymentConditionsDTO $paymentConditions,
        public readonly ?ContractParametersDTO $contractParameters,
        public readonly ?BankRequisitesDTO $bankRequisitesOrganization,
        public readonly ?BankRequisitesDTO $bankRequisitesContractor,
        public readonly ?array $additionalAgreements = [],
        public readonly ?ContractParametersDTO $firstAgreementParameters = null,
        public readonly ?MedicalAccreditationDTO $medicalAccreditation = null,
        public readonly ?string $id,
        public readonly ?string $state = null,
        public readonly ?MetaDTO $meta = null)
    {
    }

    /**
     * @throws Exception
     */
    public static function createFromArray(array $array): self
    {
        $contractTariff = ContractTariffDTO::createFromArray($array['contractTariff']);
        $paymentConditions = PaymentConditionsDTO::createFromArray($array['paymentConditions']);
        $medicalAccreditation = MedicalAccreditationDTO::createFromArray($array['medicalAccreditation']);
        $contractParameters = ContractParametersDTO::createFromArray($array['contractParameters']);
        $bankRequisitesOrganization = BankRequisitesDTO::createFromArray($array['bankRequisitesOrganization']);
        $bankRequisitesContractor = BankRequisitesDTO::createFromArray($array['bankRequisitesContractor']);
        
        $firstAgreementParameters = null;
        if (array_key_exists('firstAgreementParameters', $array) && ! empty($array['firstAgreementParameters'])) {
            $firstAgreementParameters = ContractParametersDTO::createFromArray($array['firstAgreementParameters']);
        }

        $additionalAgreements = array_map(
            fn ($agreement) => AdditionalAgreementDTO::createFromArray($agreement),
            $array['additionalAgreements']
        );

        $contractorId = null;
        if (array_key_exists('contractor', $array) && ! empty($array['contractor'])) {
            $contractorId = $array['contractor']['id'];
        }

        $state = DocumentState::INITIAL;
        if (array_key_exists('state', $array) && ! empty($array['state']) && is_string($array['state'])) {
            $state =  $array['state'];
        }

        $meta = null;
        if (array_key_exists('__meta', $array) && ! empty($array['__meta'])) {
            $meta =  MetaDTO::createFromArray($array['__meta']);
        }
               
        return new self(
            contractorId: $contractorId,
            contractTariff: $contractTariff,
            paymentConditions: $paymentConditions,
            additionalAgreements: $additionalAgreements,
            medicalAccreditation: $medicalAccreditation,
            contractParameters: $contractParameters,
            firstAgreementParameters: $firstAgreementParameters,
            bankRequisitesOrganization: $bankRequisitesOrganization,
            bankRequisitesContractor: $bankRequisitesContractor,
            id: $array['id'] ?? null,
            state: $state,
            meta: $meta
        );
    }

    public function toArray(): array
    {
        $agreements = array_map(
            fn ($agreement) => $agreement->toArray(),
            $this->additionalAgreements
        );

        $state =  DocumentStateFactory::createState($this->state);

        return [
            'state' => $state->getTitle(),
            'contractorId' => $this->contractorId,
            'contractTariff' => $this->contractTariff->toArray(),
            'paymentConditions' => $this->paymentConditions->toArray(),
            'additionalAgreements' => $agreements,
            'medicalAccreditation' => $this->medicalAccreditation->toArray(),
            'contractParameters' => $this->contractParameters->toArray(),
            'firstAgreementParameters' => $this->firstAgreementParameters->toArray(),
            'bankRequisitesOrganization' => $this->bankRequisitesOrganization->toArray(),
            'bankRequisitesContractor' => $this->bankRequisitesContractor->toArray(),
            'id' => $this->id ?? null,
            '__meta' => $this->meta
        ];
    }
}
