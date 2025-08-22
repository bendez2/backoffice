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

namespace Application\UseCase\Contractor;

use Domain\Entities\Contract;
use Common\Constants\MessageKey;
use Hyperf\Di\Annotation\Inject;
use Domain\Entities\Organization;
use Application\DTO\OrganizationDTO;
use Hyperf\Contract\TranslatorInterface;
use Application\Exception\DBItemNotFoundException;
use Domain\Service\Organization\OrganizationService;
use Domain\Repository\OrganizationRepositoryInterface;

class UpdateContractor
{
    #[Inject]
    private OrganizationRepositoryInterface $organizationRepository;

    #[Inject]
    private OrganizationService $organizationService;

    #[Inject]
    private TranslatorInterface $translator;

    /**
     * Update Satil organization
     *
     * @param OrganizationDTO $organizationDTO
     * @param OrganizationDTO $contractorDTO
     * @return array<string, mixed>
     */
    public function execute(
        OrganizationDTO $organizationDTO, 
        OrganizationDTO $contractorDTO): array
    {
        
        $oldContractorDTO = $this->organizationRepository->getById($contractorDTO->id);
        if (!$oldContractorDTO) {
            throw new DBItemNotFoundException(
                $this->translator->trans(
                    'messages.exceptions.dbFailureItemNotFound',
                    [
                        'element' => 'Organization',
                        'collection' => 'organizations',
                        'elementId' => $contractorDTO->id,
                    ]
                )
            );
        }
        $oldContractor = Organization::mapDTOToEntity($oldContractorDTO);

        $contractor = Organization::mapDTOToEntity($contractorDTO);

        $updatedContractor = $this->organizationService->update($oldContractor, $contractor);

        $result = $this->organizationRepository->updateOrganization($updatedContractor);
        
        $organizationToUpdateDTO = $this->organizationRepository->getById($organizationDTO->id);
        if (!$organizationToUpdateDTO) {
            throw new DBItemNotFoundException(
                $this->translator->trans(
                    'messages.exceptions.dbFailureItemNotFound',
                    [
                        'element' => 'Organization',
                        'collection' => 'organizations',
                        'elementId' => $organizationDTO->id,
                    ]
                )
            );
        }

        $organizationToUpdate = Organization::mapDTOToEntity($organizationToUpdateDTO);

        $updatedOrganization = $this->organizationService->updateContracts(
            $organizationToUpdate, 
            $organizationDTO->contracts, 
            $contractor->getId());

        $result = $this->organizationRepository->updateOrganization($updatedOrganization);

        if ($result) {
            return ['result' => MessageKey::SUCCESS];
        }

        return ['result' => MessageKey::ERROR];
    }
}
