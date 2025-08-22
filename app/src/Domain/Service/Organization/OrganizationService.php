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

namespace Domain\Service\Organization;

use DateTime;
use Domain\Entities\Contract;
use Domain\ValueObjects\Meta;
use Hyperf\Di\Annotation\Inject;
use Domain\Entities\Organization;
use Common\Constants\DocumentState;
use Domain\ValueObjects\StateHistory;
use Common\Constants\OrganizationState;
use Domain\Service\Organization\OrganizationUpdater;
use Domain\Service\Organization\OrganizationHydrater;
use Domain\Service\Organization\OrganizationValidator;
use Domain\ValueObjects\ContractorType;
use Domain\ValueObjects\DocumentState\DocumentStateFactory;
use Domain\ValueObjects\OrganizationState\OrganizationStateFactory;

class OrganizationService
{
    #[Inject]
    private OrganizationValidator $validator;

    #[Inject]
    private OrganizationUpdater $updater;

    #[Inject]
    private OrganizationHydrater $hydrater;

    public function validateBeforeCreating(Organization $organization): void
    {
        $this->validator->validateDublicates($organization);
        $this->validator->validate($organization);
    }

    public function validateBeforeUpdating(Organization $organization): void
    {
        $this->validator->validate($organization);
    }

    public function update(Organization $oldOrganization, Organization $organization): Organization
    {
        $updatedOrganization = $this->updater->update($oldOrganization, $organization);

        $organizationHydrated = $this->hydrate($updatedOrganization);

        $this->validateBeforeUpdating($organizationHydrated);

        return $updatedOrganization;
    }

    public function updateContracts(
        Organization $organizationToUpdate,
        array $contracts,
        string $newContractorId
    ): Organization {
        $newContracts = array_map(
            function ($contractDTO) use ($newContractorId) {
                $contract = Contract::mapDTOToEntity($contractDTO);

                $contract->getContractor()->setId($newContractorId);

                $newAgreements = array_map(
                    function ($agreement) use ($newContractorId) {
                        $agreement->getContractor()->setId($newContractorId);
                        return $agreement;
                    },
                    $contract->getAdditionalAgreements()
                );

                $contract->setAdditionalAgreements($newAgreements);

                return $contract;
            },
            $contracts
        );

        $updatedContracts = $this->updater->updateContracts($organizationToUpdate, $newContracts);
        $organizationToUpdate->setContracts($updatedContracts);

        return $organizationToUpdate;
    }

    public function hydrate(Organization $organization): Organization
    {
        return $this->hydrater->hydrate($organization);
    }

    public function activate(Organization $organization): void
    {
        $organization->getState()->activate($organization);
    }

    public function reset(Organization $organization): void
    {
        $organization->getState()->reset($organization);
    }

    public function deactivate(Organization $organization): void
    {
        $organization->getState()->deactivate($organization);
    }

    public function create(Organization $organization): Organization
    {
        $now = new DateTime('now');

        $meta = new Meta(
            createdAt: $now,
            updatedAt: $now,
            deletedAt: null,
            stateHistory: [],
        );
        $organization->setMeta($meta);

        $initialState = OrganizationStateFactory::createState(OrganizationState::INITIAL);
        $organization->setState($initialState);

        $initialStateHistoryRecord = new StateHistory(
            datetime: new DateTime('now'),
            state: OrganizationState::INITIAL,
            userId: null
        );
        $organization->getMeta()->addStateHistory($initialStateHistoryRecord);

        /**
         * @var Contract $contract
         */
        foreach ($organization->getContracts() as $contract) {
            $contract->setMeta(new Meta(
                createdAt: $now,
                updatedAt: $now,
                deletedAt: null,
                stateHistory: [],
            ));

            $initialState = DocumentStateFactory::createState(DocumentState::INITIAL);
            $contract->setState($initialState);
            $contract->getMeta()->addStateHistory(new StateHistory(
                datetime: $now,
                state: DocumentState::INITIAL,
                userId: null
            ));

            foreach ($contract->getAdditionalAgreements() as $agreement) {
                $agreement->setMeta(new Meta(
                    createdAt: $now,
                    updatedAt: $now,
                    deletedAt: null,
                    stateHistory: [],
                ));

                $initialState = DocumentStateFactory::createState(DocumentState::INITIAL);
                $agreement->setState($initialState);
                $agreement->getMeta()->addStateHistory(new StateHistory(
                    datetime: $now,
                    state: DocumentState::INITIAL,
                    userId: null
                ));
            }
        }

        $organizationHydrated = $this->hydrate($organization);

        $this->validateBeforeCreating($organizationHydrated);

        return $organization;
    }

    public function hasActiveSatilContracts(Organization $organization): bool
    {
        return $this->validator->hasActiveSatilContracts($organization);
    }
}
