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

namespace Domain\Repository;

use Domain\Entities\Contract;
use Domain\Entities\Organization;
use Application\DTO\OrganizationDTO;
use Domain\Entities\AdditionalAgreement;

interface OrganizationRepositoryInterface
{
    /**
     * Create new organization
     *
     * @param Organization $organization
     * @return boolean
     */
    public function createOrganization(Organization $organization): bool;

    /**
     * Update organization
     *
     * @param Organization $organization
     * @return boolean
     */
    public function updateOrganization(Organization $organization): bool;

    /**
     * Delete organization by its ID
     *
     * @param string $organizationId
     * @return bool
     */
    public function deleteById(string $organizationId): bool;

    /**
     * Get organization by its ID
     *
     * @param string $organizationId
     * @return OrganizationDTO|null
     */
    public function getById(string $organizationId): ?OrganizationDTO;

    /**
     * @param string $inn
     * @param string $kpp
     * @return ?OrganizationDTO
     */
    public function getByInnAndKpp(string $inn, string $kpp): ?OrganizationDTO;

    /**
     * Find all satil organizations
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findAllSatil(?int $limit = 100, ?int $offset = null): array;

    /**
     * Find all satil organizations in active state
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findActiveSatil(?int $limit = 100, ?int $offset = null): array;

    /**
     * Find all diler/monocompany organizations
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findAllDilers(?int $limit = 100, ?int $offset = null): array;

    /**
     * Find all diler/monocompany organizations in active state
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findActiveDilers(?int $limit = 100, ?int $offset = null): array;

    /**
     * Find all client organizations
     *
     * @param integer|null $limit
     * @param integer|null $offset
     * @return array
     */
    public function findAllClients(?int $limit = 100, ?int $offset = null): array;

    /**
     * Find satil organization by its contract ID
     *
     * @param string $contractId
     * @return ?OrganizationDTO
     */
    public function findSatilByContract(string $contractId): ?OrganizationDTO;

    /**
     * Remove bank requisites by its name
     *
     * @param string $organizationId
     * @param string $name
     * @return boolean
     */
    public function removeBankRequisitesByName(string $organizationId, string $name): bool;

    /**
     * Find all satil relations for the diler
     *
     * @param string $dilerId
     * @return ?OrganizationDTO
     */
    public function findDilerSatil(string $dilerId): ?OrganizationDTO;

    /**
     * Find all clients for their Satil contract id
     *
     * @param string $contractId
     * @return array
     */
    public function findClientsBySatilContractId(string $contractId): array;

    /**
     * Update contract in the relation by its ID
     *
     * @param string $relationId
     * @param Contract $contract
     * @return boolean
     */
    public function updateContract(string $relationId, Contract $contract): bool;

    /**
     * Update contract agreement in the relation by its ID
     *
     * @param string $relationId
     * @param string $contractId
     * @param AdditionalAgreement $agreement
     * @return boolean
     */
    public function updateAgreement(
        string $relationId,
        string $contractId,
        AdditionalAgreement $agreement
    ): bool;
}
