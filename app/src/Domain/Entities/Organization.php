<?php
declare(strict_types=1);

namespace Domain\Entities;

use Application\DTO\MetaDTO;
use Domain\ValueObjects\Meta;
use Application\DTO\OrganizationDTO;
use Domain\Entities\ContractInterface;
use Domain\ValueObjects\ContactPerson;
use Common\Constants\OrganizationState;
use Domain\ValueObjects\BankRequisites;
use Domain\ValueObjects\ContractorType;
use Domain\Entities\Trait\MetaDataTrait;
use Domain\ValueObjects\OrganizationRequisites;
use Application\Exception\InvalidOrganizationStateException;
use Domain\ValueObjects\OrganizationState\OrganizationStateFactory;
use Domain\ValueObjects\OrganizationState\OrganizationStateInterface;

class Organization
{
    use MetaDataTrait;
    
    public function __construct(
        private ?string                     $id = null,
        private ?OrganizationStateInterface $state = null,
        private ?ContractorType             $contractorType = null,
        private ?ContractInterface          $satilContract = null,
        private ?OrganizationRequisites     $organizationRequisites = null,
        private ?ContactPerson              $contactPerson = null,
        private ?ContactPerson              $administrator = null,
        private ?array                      $bankRequisites = [],
        private array                       $contracts = [],
        ?Meta                               $meta = null) 
    {
        $this->setMeta($meta);
    }

    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param string|null $id
     */
    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    /**
     * @param ?OrganizationRequisites $organizationRequisites
     *
     * @return void
     */
    public function setOrganizationRequisites(?OrganizationRequisites $organizationRequisites): void
    {
        $this->organizationRequisites = $organizationRequisites;
    }

    /**
     * @return OrganizationRequisites|null
     */
    public function getOrganizationRequisites(): ?OrganizationRequisites
    {
        return $this->organizationRequisites;
    }

    /**
     * @return ?ContactPerson
     */
    public function getContactPerson(): ?ContactPerson
    {
        return $this->contactPerson;
    }

    /**
     * @param ?ContactPerson $contactPerson
     */
    public function setContactPerson(?ContactPerson $contactPerson): void
    {
        $this->contactPerson = $contactPerson;
    }

    public function addBankRequisites(?BankRequisites $requisites): void
    {
        $this->bankRequisites[] = $requisites;
    }

    public function getBankRequisites(): array|null
    {
        return $this->bankRequisites;
    }

    public function setBankRequisites(?array $bankRequisites): void
    {
        $this->bankRequisites = $bankRequisites;
    }

    public function getAdministrator(): ?ContactPerson
    {
        return $this->administrator;
    }

    public function setAdministrator(?ContactPerson $administrator): void
    {
        $this->administrator = $administrator;
    }

    public function getContracts(): ?array
    {
        return $this->contracts;
    }

    public function addContract(Contract $contract): void
    {
        $this->contracts[] = $contract;
    }

    public function setContracts(?array $contracts): void
    {
        $this->contracts = $contracts;
    }

    public function getContractorType(): ?ContractorType
    {
        return $this->contractorType;
    }

    public function setContractorType(?ContractorType $contractorType): void
    {
        $this->contractorType = $contractorType;
    }

    public function getSatilContract(): ?ContractInterface
    {
        return $this->satilContract;
    }

    public function setSatilContract(?ContractInterface $satilContract): void
    {
        $this->satilContract = $satilContract;
    }

    /**
     * @return ?OrganizationStateInterface $state
     */
    public function getState(): ?OrganizationStateInterface
    {
        return $this->state;
    }

    public function setState(?OrganizationStateInterface $state): void
    {
        $this->state = $state;
    }

    /**
     * @throws InvalidOrganizationStateException
     */
    public static function mapDTOToEntity(OrganizationDTO $organizationDTO): Organization
    {       
        $organizationRequisites = null;
        if ($organizationDTO->organizationRequisites) {
            $organizationRequisites = OrganizationRequisites::mapDTOToEntity($organizationDTO->organizationRequisites);
        }
        
        $contactPerson = null;
        if ($organizationDTO->contactPerson) {
            $contactPerson = ContactPerson::mapDTOToEntity($organizationDTO->contactPerson);
        }
        
        $bankRequisites = [];
        if (! empty($organizationDTO->bankRequisites)) {
            $bankRequisites = array_map(
                fn ($requisiteDTO) => BankRequisites::mapDTOToEntity($requisiteDTO),
                $organizationDTO->bankRequisites
            );
        }

        $administrator = null;
        if ($organizationDTO->administrator) {
            $administrator = ContactPerson::mapDTOToEntity($organizationDTO->administrator);
        }

        $contracts = array_map(
            fn ($contractDTO) => Contract::mapDTOToEntity($contractDTO),
            $organizationDTO->contracts
        );

        $contractorType = null;
        if ($organizationDTO->contractorType) {
            $contractorType = ContractorType::mapDTOToEntity($organizationDTO->contractorType);
        }
        
        $satilContract = null;
        if ($organizationDTO->satilContractId) {
            $satilContract = new Contract(id: $organizationDTO->satilContractId);
        }

        if (! empty($organizationDTO->state)) {
            $state = OrganizationStateFactory::createState($organizationDTO->state);
        } else {
            $state = OrganizationStateFactory::createState(OrganizationState::INITIAL);;
        }

        $meta = Meta::mapDTOToEntity($organizationDTO->meta ?? new MetaDTO());

        $organization = new Organization(
            state: $state,
            contractorType: $contractorType,
            satilContract: $satilContract,
            organizationRequisites: $organizationRequisites,
            contactPerson: $contactPerson,
            administrator: $administrator,
            contracts: $contracts ?? [],
            bankRequisites: $bankRequisites ?? [],
            id: $organizationDTO->id,
            meta: null
        );
        $organization->setMeta($meta);

        return $organization;
    }

    /**
     * @throws Exception
     */
    public static function createFromArray(array $data): self
    {   
        $organizationRequisites = null;
        if (array_key_exists('organizationRequisites', $data) && ! empty($data['organizationRequisites'])) {
            $organizationRequisites = OrganizationRequisites::createFromArray((array) $data['organizationRequisites'] ?? []);
        } 
        
        $contactPerson = null;
        if (array_key_exists('contactPerson', $data) && ! empty($data['contactPerson'])) {
            $contactPerson = ContactPerson::createFromArray((array) $data['contactPerson']);
        } 

        $bankRequisitesArray = ! empty($data['bankRequisites']) ? (array) $data['bankRequisites'] : [];

        $bankRequisites = [];
        foreach ($bankRequisitesArray as $bankRequisitesItem) {
            $bankRequisites[] = BankRequisites::createFromArray($bankRequisitesItem);
        }

        $administrator = null;
        if (array_key_exists('administrator', $data) && ! empty($data['administrator'])) {
            $administrator = ContactPerson::createFromArray($data['administrator']);
        } 

        $contractsArray = isset($data['contracts']) ? (array)$data['contracts'] : [];
        $contracts = array_map(
            fn ($contract) => Contract::createFromArray($contract),
            $contractsArray
        );

        $contractorType = ContractorType::createFromArray($data['contractorType']);

        $satilContract = null;
        if (array_key_exists('satilContractId', $data) && ! empty($data['satilContractId'])) {
            $satilContract = new Contract(id: $data['satilContractId']);
        } 

        $state = OrganizationStateFactory::createState($data['state']) ?? null;

        $meta = Meta::createFromArray($data['__meta']);

        $organization = new self(
            state: $state,
            contractorType: $contractorType,
            satilContract: $satilContract,
            organizationRequisites: $organizationRequisites,
            contactPerson: $contactPerson,
            administrator: $administrator,
            bankRequisites: $bankRequisites,
            contracts: $contracts ?? [],
            id: $data['id'] ?? null,
            meta: null
        );
        $organization->setMeta($meta);

        return $organization;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        $contracts = array_map(
            fn ($contract) => $contract->toArray(),
            $this->getContracts()
        );

        $bankRequisites = array_map(
            fn ($requisite) => $requisite->toArray(),
            $this->getBankRequisites()
        );

        $administrator = null;
        if ($this->getAdministrator()) {
            $administrator = $this->getAdministrator()->toArray();
        }

        $satilContractArray = [];
        if ($this->getSatilContract() && ! empty($this->getSatilContract())) {
            /**
             * @var Contract $satilContract
             */
            $satilContract = $this->getSatilContract();
            $satilContractState = $satilContract->getState();
            $satilContractArray['state'] = [
                'name' => $satilContractState->getName(),
                'title' => $satilContractState->getTitle(),
            ];
            $satilContractArray['contractTariff'] = $satilContract->getContractTariff()->toArray();
            $satilContractArray['paymentConditions'] = $satilContract->getPaymentConditions()->toArray();
            $satilContractArray['medicalAccreditation'] = $satilContract->getMedicalAccreditation()->toArray();
            $satilContractArray['contractParameters'] = $satilContract->getContractParameters()->toArray();
            $satilContractArray['id'] = $satilContract->getId();
        }

        return [
            'id' => $this->getId(),
            'state' => [
                'name' => $this->getState()->getName(),
                'title' => $this->getState()->getTitle(),
            ],
            'contractorType' => $this->getContractorType()->toArray(),
            'satilContract' => $satilContractArray,
            'organizationRequisites' => $this->getOrganizationRequisites()->toArray(),
            'contactPerson' => $this->getContactPerson()->toArray(),
            'administrator' => $administrator,
            'contracts' => $contracts,
            'bankRequisites' => $bankRequisites,
            '__meta' => $this->getMeta()->toArray()
        ];
    }

    public function toDehydratedArray(): array
    {
        $contracts = array_map(
            fn ($contract) => $contract->toDehydratedArray(),
            $this->getContracts()
        );
        
        $bankRequisites = array_map(
            fn ($requisite) => $requisite->toDehydratedArray(),
            $this->bankRequisites
        );

        $administrator = null;
        if (!empty($this->getAdministrator())) {
            $administrator = $this->getAdministrator()->toDehydratedArray();
        }

        $satilContract = null;
        if ($this->getSatilContract()) {
            $satilContract = ['id' => $this->getSatilContract()->getId()];
        }
        
        return [
            'state' => $this->getState()->getName(),
            'contractorType' => $this->getContractorType()->toDehydratedArray(),
            'satilContract' => $satilContract,
            'organizationRequisites' => $this->organizationRequisites->toDehydratedArray(),
            'contactPerson' => $this->getContactPerson()->toDehydratedArray(),
            'administrator' => $administrator,
            'contracts' => $contracts,
            'bankRequisites' => $bankRequisites,
            '__meta' => $this->getMeta()->toDehydratedArray()
        ];
    }
}