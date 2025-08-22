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

namespace Port\Controller;

use Application\DTO\OrganizationDTO;
use Application\UseCase\Contractor\CreateContractor;
use Application\UseCase\Contractor\UpdateContractor;
use Port\Validators\Contractor\CreateContractorValidator;
use Port\Validators\Contractor\UpdateContractorValidator;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;
use Hyperf\HttpServer\Contract\ResponseInterface as HyperfResponse;

class ContractorController extends AbstractController
{
    public function create(CreateContractorValidator $request, HyperfResponse $response): PsrResponseInterface
    {       
        $requestData = $request->validated();

        $organizationDTO = OrganizationDTO::createFromArray($requestData['organization']);
        $contractorDTO = OrganizationDTO::createFromArray($requestData['contractor']);
        
        $result = (new CreateContractor())->execute(
            $organizationDTO, 
            $contractorDTO);

        return $response->json($result);
    }

    public function update(UpdateContractorValidator $request, HyperfResponse $response): PsrResponseInterface
    {
        $requestData = $request->validated();

        $organizationDTO = OrganizationDTO::createFromArray($requestData['organization']);
        $contractorDTO = OrganizationDTO::createFromArray($requestData['contractor']);

        $result = (new UpdateContractor())->execute(
            $organizationDTO,
            $contractorDTO);

        return $response->json($result);
    }
}
