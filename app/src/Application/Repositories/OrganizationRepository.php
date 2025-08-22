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

namespace Application\Repositories;

use MongoDB\BSON\ObjectId;
use MongoDB\Model\BSONArray;
use Domain\Entities\Contract;
use MongoDB\Model\BSONDocument;
use Hyperf\Di\Annotation\Inject;
use Domain\Entities\Organization;
use Application\DTO\OrganizationDTO;
use Common\Constants\OrganizationState;
use Domain\ValueObjects\ContractorType;
use Domain\Entities\AdditionalAgreement;
use Hyperf\Contract\TranslatorInterface;
use Application\Repositories\RepositoryTrait;
use Adapter\Interface\MongoDBAdapterInterface;
use Domain\Repository\OrganizationRepositoryInterface;
use Application\Exception\FailedOnDBQueryProcessingException;

class OrganizationRepository implements OrganizationRepositoryInterface
{
    use RepositoryTrait;

    private const array IS_ACTIVE = [
        'state' => OrganizationState::ACTIVE,
    ];

    private const array IS_SATIL = [
        'contractorType.name' => ContractorType::SATIL
    ];

    private const array IS_DILER = [
        'contractorType.name' => [
            '$in' => [ContractorType::DILER, ContractorType::MONO]
        ]
    ];

    private const array IS_CLIENT = [
        'contractorType.name' => [
            '$in' => [ContractorType::CLIENT, ContractorType::SELF]
        ]
    ];

    #[Inject]
    private TranslatorInterface $translator;

    #[Inject]
    private MongoDBAdapterInterface $mongoDbAdapter;

    /**
     * Transform document identifications to normal string "id".
     *
     * @param BSONArray $contracts
     * @return array<string, mixed>
     */
    private function getOrganizationWithNormalId(BSONDocument $organization): array
    {
        $contracts = $organization->offsetGet('contracts');

        $contractsWithNormalId = array_map(
            function (BSONDocument $contract) {
                /**
                 * @var ObjectId $objectId
                 */
                $objectId = $contract->offsetGet('id');

                $contractWithNormalId = $this->transformIdField(
                    $objectId,
                    json_decode(json_encode($contract), true)
                );

                if ($contract->offsetExists('additionalAgreements')) {
                    $agreements = $contract->offsetGet('additionalAgreements');

                    $agreementsWithNormalId = array_map(
                        function (BSONDocument $agreement) {
                            /**
                             * @var ObjectId $objectId
                             */
                            $objectId = $agreement->offsetGet('id');

                            return $this->transformIdField(
                                $objectId,
                                json_decode(json_encode($agreement), true)
                            );
                        },
                        iterator_to_array($agreements)
                    );

                    $contractWithNormalId['additionalAgreements'] = $agreementsWithNormalId;
                }

                return $contractWithNormalId;
            },
            iterator_to_array($contracts)
        );

        /**
         * @var ObjectId $objectId
         */
        $objectId = $organization->offsetGet('_id');

        $organizationWithNormalId = $this->transformIdField(
            $objectId,
            json_decode(json_encode($organization), true)
        );

        $organizationWithNormalId['contracts'] = $contractsWithNormalId;

        return $organizationWithNormalId;
    }

    /**
     * Create new organization
     *
     * @param Organization $organization
     * @return boolean
     */
    public function createOrganization(Organization $organization): bool
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $insertResult = $collection->insertOne($organization->toDehydratedArray());

        $insertedId = $insertResult->getInsertedId();
        if (! $insertedId) {
            throw new FailedOnDBQueryProcessingException(
                $this->translator->trans(
                    'messages.exceptions.dbInsertOperationFailure',
                    ['collection' => 'organizations']
                )
            );
        }

        return true;
    }

    /**
     * Update organization
     *
     * @param Organization $organization
     * @return boolean
     */
    public function updateOrganization(Organization $organization): bool
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $result = $collection->replaceOne(
            ['_id' => new ObjectId($organization->getId())],
            $organization->toDehydratedArray()
        );

        if (! $result->getMatchedCount()) {
            throw new FailedOnDBQueryProcessingException(
                $this->translator->trans(
                    'messages.exceptions.dbFailureItemNotFound',
                    [
                        'element' => 'Organization',
                        'collection' => 'organizations',
                        'elementId' => $organization->getId(),
                    ]
                )
            );
        }

        return true;
    }

    /**
     * Delete organization by its ID
     *
     * @param string $organizationId
     * @return bool
     */
    public function deleteById(string $organizationId): bool
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $result = $collection->deleteOne([
            '_id' => new ObjectId($organizationId)
        ]);

        return $result->getDeletedCount() > 0;
    }

    /**
     * Get organization by its ID
     *
     * @param string $organizationId
     * @return OrganizationDTO|null
     */
    public function getById(string $organizationId): ?OrganizationDTO
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $organization = $collection->findOne(
            ['_id' => new ObjectId($organizationId)]
        );

        if ($organization === null) {
            return null;
        }

        $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

        return OrganizationDTO::createFromArray((array) $organizationWithNormalId);
    }

    /**
     * @param string $inn
     * @param string $kpp
     * @return ?OrganizationDTO
     */
    public function getByInnAndKpp(string $inn, string $kpp): ?OrganizationDTO
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $organization = $collection->findOne([
            'organizationRequisites.inn' => $inn,
            'organizationRequisites.kpp' => $kpp
        ]);

        if ($organization === null) {
            return null;
        }

        $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

        return OrganizationDTO::createFromArray((array) $organizationWithNormalId);
    }

    /**
     * Find all satil organizations
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findAllSatil(?int $limit = 100, ?int $offset = null): array
    {
        $result = $this->mongoDbAdapter
            ->database
            ->selectCollection('organizations')
            ->find(self::IS_SATIL);

        $organizations = [];
        foreach (iterator_to_array($result) as $organization) {
            $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

            $organizations[] = OrganizationDTO::createFromArray((array) $organizationWithNormalId);
        }

        return $organizations;
    }

    /**
     * Find all satil organizations in active state
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findActiveSatil(?int $limit = 100, ?int $offset = null): array
    {
        $result = $this->mongoDbAdapter
            ->database
            ->selectCollection('organizations')
            ->find(
                array_merge(
                    self::IS_SATIL,
                    self::IS_ACTIVE
                )
            );

        $organizations = [];
        foreach (iterator_to_array($result) as $organization) {
            $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

            $organizations[] = OrganizationDTO::createFromArray((array) $organizationWithNormalId);
        }

        return $organizations;
    }

    /**
     * Find all diler/monocompany organizations
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findAllDilers(?int $limit = 100, ?int $offset = null): array
    {
        $organizations = $this->mongoDbAdapter
            ->database
            ->selectCollection('organizations')
            ->find(
                array_merge(
                    self::IS_DILER
                )
            );

        $allDilers = [];

        foreach (iterator_to_array($organizations) as $organization) {
            $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

            $allDilers[] = OrganizationDTO::createFromArray((array) $organizationWithNormalId);
        }

        return $allDilers;
    }

    /**
     * Find all diler/monocompany organizations in active state
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findActiveDilers(?int $limit = 100, ?int $offset = null): array
    {
        $organizations = $this->mongoDbAdapter
        ->database
        ->selectCollection('organizations')
        ->find(
            array_merge(
                self::IS_DILER,
                self::IS_ACTIVE
            )
        );

        $activeDilers = [];
        foreach (iterator_to_array($organizations) as $organization) {
            $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

            $activeDilers[] = OrganizationDTO::createFromArray((array) $organizationWithNormalId);
        }

        return $activeDilers;
    }

    /**
     * Find all client organizations
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findAllClients(?int $limit = 100, ?int $offset = null): array
    {
        $organizations = $this->mongoDbAdapter
        ->database
        ->selectCollection('organizations')
        ->find(self::IS_CLIENT);

        $allClients = [];
        foreach (iterator_to_array($organizations) as $organization) {
            $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

            $allClients[] = OrganizationDTO::createFromArray((array) $organizationWithNormalId);
        }

        return $allClients;
    }

    /**
     * Find satil organization by its contract ID
     *
     * @param string $contractId
     * @return ?OrganizationDTO
     */
    public function findSatilByContract(string $contractId): ?OrganizationDTO
    {
        $organization = $this->mongoDbAdapter
            ->database
            ->selectCollection('organizations')
            ->findOne(
                array_merge(
                    [
                        '$or' => [
                            ['contracts.id' => new ObjectId($contractId)],
                            ['contracts.additionalAgreements.id' => new ObjectId($contractId)]
                        ]
                    ],
                    self::IS_SATIL
                )
            );

        if ($organization === null) {
            return null;
        }

        $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

        return OrganizationDTO::createFromArray((array) $organizationWithNormalId);
    }

    /**
     * Find all satil relations for the diler
     *
     * @param string $dilerId
     * @return ?OrganizationDTO
     */
    public function findDilerSatil(string $dilerId): ?OrganizationDTO
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $organization = $collection->findOne(array_merge(
            ['contracts.contractor.id' => $dilerId],
            self::IS_SATIL
        ));

        if ($organization === null) {
            return null;
        }

        $organizationWithNormalId = $this->getOrganizationWithNormalId($organization);

        return OrganizationDTO::createFromArray((array) $organizationWithNormalId);
    }

    /**
     * Find all clients for their Satil contract id
     *
     * @param string $contractId
     * @return array
     */
    public function findClientsBySatilContractId(string $contractId): array
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $clients = $collection->find(
            array_merge(
                ['satilContract.id' => $contractId],
                self::IS_CLIENT
            )
        );

        $allClients = [];
        foreach (iterator_to_array($clients) as $client) {
            $clientWithNormalId = $this->getOrganizationWithNormalId($client);

            $allClients[] = OrganizationDTO::createFromArray((array) $clientWithNormalId);
        }

        return $allClients;
    }

    /**
     * Remove bank requisites by its name
     *
     * @param string $organizationId
     * @param string $name
     * @return boolean
     */
    public function removeBankRequisitesByName(string $organizationId, string $name): bool
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $result = $collection->updateOne(
            ['_id' => new ObjectId($organizationId)],
            ['$pull' => ['bankRequisites' => ['name' => $name]]]
        );

        if (! $result->getModifiedCount()) {
            throw new FailedOnDBQueryProcessingException(
                $this->translator->trans(
                    'messages.exceptions.dbFailureItemNotFound',
                    [
                        'element' => 'Organization',
                        'collection' => 'organizations',
                        'elementId' => $organizationId,
                    ]
                )
            );
        }

        return true;
    }

    /**
     * Update contract in the relation by its ID
     *
     * @param string $organizationId
     * @param Contract $contract
     * @return boolean
     */
    public function updateContract(string $organizationId, Contract $contract): bool
    {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $result = $collection->updateOne(
            [
                '_id' => new ObjectId($organizationId),
                'contracts.id' => new ObjectId($contract->getId()),
            ],
            [
                '$set' => [
                    'contracts.$[contract]' => $contract->toDehydratedArray(),
                ],
            ],
            [
                'arrayFilters' => [
                    ['contract.id' => new ObjectId($contract->getId())],
                ],
            ]
        );

        if (! $result->getMatchedCount()) {
            throw new FailedOnDBQueryProcessingException(
                $this->translator->trans(
                    'messages.exceptions.dbUpdateOperationFailure',
                    [
                        'collection' => 'relations',
                        'elementId' => $organizationId,
                    ]
                )
            );
        }

        return true;
    }

    /**
     * Update contract agreement in the relation by its ID
     *
     * @param string $organizationId
     * @param string $contractId
     * @param AdditionalAgreement $agreement
     * @return boolean
     */
    public function updateAgreement(
        string $organizationId,
        string $contractId,
        AdditionalAgreement $agreement
    ): bool {
        $collection = $this->mongoDbAdapter->database->selectCollection('organizations');

        $result = $collection->updateOne(
            [
                '_id' => new ObjectId($organizationId),
                'contracts.id' => new ObjectId($contractId),
                'contracts.additionalAgreements.id' => new ObjectId($agreement->getId()),
            ],
            [
                '$set' => [
                    'contracts.$[contract].additionalAgreements.$[additionalAgreement]' => $agreement->toDehydratedArray(),
                ],
            ],
            [
                'arrayFilters' => [
                    ['contract.id' => new ObjectId($contractId)],
                    ['additionalAgreement.id' => new ObjectId($agreement->getId())],
                ],
            ]
        );

        if (! $result->getMatchedCount()) {
            throw new FailedOnDBQueryProcessingException(
                $this->translator->trans(
                    'messages.exceptions.dbUpdateOperationFailure',
                    [
                        'collection' => 'relations',
                        'elementId' => $organizationId,
                    ]
                )
            );
        }

        return true;
    }
}
