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

use Domain\ValueObjects\OrganizationRequisites;

class OrganizationRequisitesService
{
    public function __construct(private Validator $validator)
    {
    }

    public function validate(OrganizationRequisites $organizationRequisites): void
    {
        $this->validator->validate($organizationRequisites);
    }
}
