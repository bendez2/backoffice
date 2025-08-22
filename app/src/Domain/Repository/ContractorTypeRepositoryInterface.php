<?php

namespace Domain\Repository;

use Application\DTO\ContractorTypeDTO;

interface ContractorTypeRepositoryInterface
{
    /**
     * Find all contractor types
     *
     * @return array
     */
    public function getAll(): array;

    /**
     * Find contractor type by its name
     *
     * @param string $name
     * @return ContractorTypeDTO|null
     */
    public function getByName(string $name): ?ContractorTypeDTO;

    /**
     * Find all contractor types for satil-diler relation
     *
     * @return array
     */
    public function getAllForSatil(): array;

    /**
     * Find all contractor types for diler-client relation
     *
     * @return array
     */
    public function getAllForDiler(): array;

    /**
     * Find all contractor types for monocompany-client relation
     *
     * @return array
     */
    public function getAllForMonocompany(): array;
}