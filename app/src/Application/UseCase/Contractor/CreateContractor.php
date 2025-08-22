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
use Domain\ValueObjects\ContractorType;
use Hyperf\Contract\TranslatorInterface;
use Application\Exception\DBItemNotFoundException;
use Domain\Service\Organization\OrganizationService;
use Domain\Repository\OrganizationRepositoryInterface;

class CreateContractor
{
    #[Inject]
    private OrganizationRepositoryInterface $organizationRepository;

    #[Inject]
    private OrganizationService $organizationService;

    #[Inject]
    private TranslatorInterface $translator;

    /**
     * Create organization
     *
     * @param OrganizationDTO $organizationDTO
     * @param OrganizationDTO $contractorDTO
     * @return array<string, mixed>
     */
    public function execute(
        OrganizationDTO $organizationDTO,
        OrganizationDTO $contractorDTO
    ): array {
        $contractor = Organization::mapDTOToEntity($contractorDTO);

        $contractor = $this->organizationService->create($contractor);

        $result = $this->organizationRepository->createOrganization($contractor);

        $contractorInn = $contractor->getOrganizationRequisites()->getInn();
        $contractorKpp = $contractor->getOrganizationRequisites()->getKpp();
        $newContractorDTO = $this->organizationRepository->getByInnAndKpp($contractorInn, $contractorKpp);
        if (!$newContractorDTO) {
            throw new DBItemNotFoundException(
                $this->translator->trans(
                    'messages.exceptions.dbFailureItemNotFound',
                    [
                        'element' => 'Organization',
                        'collection' => 'organizations',
                        'elementId' => $contractorInn,
                    ]
                )
            );
        }
        $newContractor = Organization::mapDTOToEntity($newContractorDTO);

        if ($newContractor->getContractorType()->getName() !== ContractorType::DILER) {
            return ['result' => MessageKey::SUCCESS];
        }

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
            $newContractor->getId()
        );

        $result = $this->organizationRepository->updateOrganization($updatedOrganization);

        if ($result) {
            return ['result' => MessageKey::SUCCESS];
        }

        return ['result' => MessageKey::ERROR];
    }
}
