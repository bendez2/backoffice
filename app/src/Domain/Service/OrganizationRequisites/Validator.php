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

namespace Domain\Service\OrganizationRequisites;

use Hyperf\Contract\TranslatorInterface;
use Domain\ValueObjects\OrganizationRequisites;
use Application\Exception\InvalidFieldTypeException;
use Domain\Repository\OrganizationRepositoryInterface;
use Application\Exception\MissedRequiredFieldException;

class Validator
{
    public function __construct(
        private OrganizationRepositoryInterface $organizationRepository,
        private TranslatorInterface             $translator
    ) {
    }

    public function validate(OrganizationRequisites $organizationRequisites): void
    {
        if (!$organizationRequisites instanceof OrganizationRequisites) {
            throw new InvalidFieldTypeException(
                $this->translator->trans(
                    'messages.exceptions.invalidFieldType',
                    [
                        'fieldName' => 'OrganizationRequisites',
                        'typeExpected' => 'OrganizationRequisites',
                        'typeExpected' => gettype($organizationRequisites)
                    ]
                )
            );
        }

        if (empty($organizationRequisites->getInn())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.Inn']
                )
            );
        }

        if (empty($organizationRequisites->getOrganizationType())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.OrganizationType']
                )
            );
        }

        if (empty($organizationRequisites->getRegistrationCountry())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.RegistrationCountry']
                )
            );
        }

        if (empty($organizationRequisites->getOrganizationShortName())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.OrganizationShortName']
                )
            );
        }

        if (empty($organizationRequisites->getOrganizationFullName())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.OrganizationFullName']
                )
            );
        }

        if (empty($organizationRequisites->getDateOfStateRegistration())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.getDateOfStateRegistration']
                )
            );
        }

        if (empty($organizationRequisites->getGeneralDirector())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.GeneralDirector']
                )
            );
        }

        if (empty($organizationRequisites->getLegalAddress())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.LegalAddress']
                )
            );
        }

        if (empty($organizationRequisites->getPostalAddress())) {
            throw new MissedRequiredFieldException(
                $this->translator->trans(
                    'messages.exceptions.requiredFieldMissing',
                    ['fieldName' => 'OrganizationRequisites.PostalAddress']
                )
            );
        }

        if ($organizationRequisites->getOrganizationType() === OrganizationRequisites::ORGANIZATION_TYPE['legal']) {
            if (empty($organizationRequisites->getOgrn())) {
                throw new MissedRequiredFieldException(
                    $this->translator->trans(
                        'messages.exceptions.requiredFieldMissing',
                        ['fieldName' => 'OrganizationRequisites.Ogrn']
                    )
                );
            }

            if (empty($organizationRequisites->getKpp())) {
                throw new MissedRequiredFieldException(
                    $this->translator->trans(
                        'messages.exceptions.requiredFieldMissing',
                        ['fieldName' => 'OrganizationRequisites.Kpp']
                    )
                );
            }
        } else {
            if (empty($organizationRequisites->getOgrnip())) {
                throw new MissedRequiredFieldException(
                    $this->translator->trans(
                        'messages.exceptions.requiredFieldMissing',
                        ['fieldName' => 'OrganizationRequisites.Ogrnip']
                    )
                );
            }

            if (empty($organizationRequisites->getOkved())) {
                throw new MissedRequiredFieldException(
                    $this->translator->trans(
                        'messages.exceptions.requiredFieldMissing',
                        ['fieldName' => 'OrganizationRequisites.Okved']
                    )
                );
            }
        }
    }
}
