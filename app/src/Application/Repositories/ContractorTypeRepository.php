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
use Hyperf\Di\Annotation\Inject;
use Application\DTO\ContractorTypeDTO;
use Domain\ValueObjects\ContractorType;
use Application\Repositories\RepositoryTrait;
use Adapter\Interface\MongoDBAdapterInterface;
use Domain\Repository\ContractorTypeRepositoryInterface;

class ContractorTypeRepository implements ContractorTypeRepositoryInterface
{
    use RepositoryTrait;
    
    #[Inject]
    private MongoDBAdapterInterface $mongoDbAdapter;

    private const array FOR_SATIL = [
        'typeFor' => ContractorType::SATIL
    ];

    private const array FOR_DILER = [
        'typeFor' => ContractorType::DILER,
    ];

    private const array FOR_MONOCOMPANY = [
        'typeFor' => ContractorType::MONO,
    ];

    /**
     * Find all contractor types
     *
     * @return array
     */
    public function getAll(): array
    {
        $result = $this->mongoDbAdapter
            ->database
            ->selectCollection('contractor_types')
            ->find();

        $contractorTypes = [];
        foreach (iterator_to_array($result) as $contractorType) {
            $contractorTypes[] = ContractorTypeDTO::createFromArray((array) $contractorType);
        }

        return $contractorTypes;
    }

    /**
     * Find contractor type by its name
     *
     * @param string $name
     * @return ContractorTypeDTO|null
     */
    public function getByName(string $name): ?ContractorTypeDTO
    {
        $result = $this->mongoDbAdapter
            ->database
            ->selectCollection('contractor_types')
            ->findOne(['name' => $name]);

        if (! $result) {
            return null;
        }

        /**
         * @var ObjectId $objectId
         */
        $objectId = $result->offsetGet('_id');

        $contractorType = json_decode(json_encode($result), true);

        $contractorTypeWithNormalId = $this->transformIdField($objectId, $contractorType);

        return ContractorTypeDTO::createFromArray((array) $contractorTypeWithNormalId);
    }

    /**
     * Find all contractor types for satil-diler relation
     *
     * @return array
     */
    public function getAllForSatil(): array
    {
        $result = $this->mongoDbAdapter
            ->database
            ->selectCollection('contractor_types')
            ->find(self::FOR_SATIL);

        $contractorTypes = [];
        foreach (iterator_to_array($result) as $contractorType) {
            $contractorTypes[] = ContractorTypeDTO::createFromArray((array) $contractorType);
        }

        return $contractorTypes;
    }

    /**
     * Find all contractor types for diler relation 
     *
     * @return array
     */
    public function getAllForDiler(): array
    {
        $result = $this->mongoDbAdapter
            ->database
            ->selectCollection('contractor_types')
            ->find(self::FOR_DILER);

        $contractorTypes = [];
        foreach (iterator_to_array($result) as $contractorType) {
            $contractorTypes[] = ContractorTypeDTO::createFromArray((array) $contractorType);
        }

        return $contractorTypes;
    }

    /**
     * Find all contractor types for client relation 
     *
     * @return array
     */
    public function getAllForMonocompany(): array
    {
        $result = $this->mongoDbAdapter
            ->database
            ->selectCollection('contractor_types')
            ->find(self::FOR_MONOCOMPANY);

        $contractorTypes = [];
        foreach (iterator_to_array($result) as $contractorType) {
            $contractorTypes[] = ContractorTypeDTO::createFromArray((array) $contractorType);
        }

        return $contractorTypes;
    }
}
