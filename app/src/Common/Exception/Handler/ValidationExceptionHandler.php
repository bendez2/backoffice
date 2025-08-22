<?php
declare(strict_types=1);

namespace Common\Exception\Handler;

use Throwable;
use Common\Constants\ErrorCode;
use Common\Constants\MessageKey;
use Hyperf\ExceptionHandler\ExceptionHandler;
use Hyperf\HttpMessage\Stream\SwooleStream;
use Hyperf\Validation\ValidationException;
use Psr\Http\Message\MessageInterface;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;
use Hyperf\HttpServer\Contract\ResponseInterface as HyperfResponse;
use Application\Exception\InvalidFieldTypeException;
use Application\Exception\NameAlreadyTakenException;
use Application\Exception\InvalidContractIdException;
use Application\Exception\InvalidFieldValueException;
use Application\Exception\ContractDublicatedException;
use Application\Exception\AgreementDublicatedException;
use Application\Exception\ContractWrongPeriodException;
use Application\Exception\FieldValueNotUniqueException;
use Application\Exception\MissedRequiredFieldException;
use Application\Exception\InvalidContractStateException;
use Application\Exception\NotAllowedTariffTypeException;
use Application\Exception\InvalidContractorStateException;
use Application\Exception\OrganizationDublicatedException;
use Application\Exception\InvalidOrganizationStateException;
use Application\Exception\ForbiddenContractorChangesException;
use Application\Exception\MedicalAccreditationWrongPeriodException;
use Application\Exception\MedicalAccreditationNotActivatedException;
use Application\Exception\OrganizationRequisitesDublicatedException;

class ValidationExceptionHandler extends ExceptionHandler
{
    public function __construct(
        protected HyperfResponse $hyperfResponse
    ) {}

    public function handle(Throwable $throwable, PsrResponseInterface $response): MessageInterface|PsrResponseInterface
    {
        if ($throwable instanceof ValidationException) {
            $this->stopPropagation();

            $data = json_encode([
                MessageKey::ERROR => $throwable->errors(),
            ], JSON_UNESCAPED_UNICODE);

            return $response->withStatus(ErrorCode::INVALID_REQUEST)
                ->withHeader('Content-Type', 'application/json')
                ->withBody(new SwooleStream($data));
        }

        $validExceptions = [
            ForbiddenContractorChangesException::class,
            InvalidContractorStateException::class,
            InvalidContractStateException::class,
            InvalidFieldTypeException::class,
            InvalidFieldValueException::class,
            InvalidOrganizationStateException::class,
            FieldValueNotUniqueException::class,
            InvalidContractIdException::class,
            MedicalAccreditationWrongPeriodException::class,
            MissedRequiredFieldException::class,
            NameAlreadyTakenException::class,
            NotAllowedTariffTypeException::class,
            OrganizationDublicatedException::class,
            OrganizationRequisitesDublicatedException::class,
            MedicalAccreditationNotActivatedException::class,
            AgreementDublicatedException::class,
            ContractDublicatedException::class,
            ContractWrongPeriodException::class,
        ];

        if (in_array(get_class($throwable), $validExceptions, true)) {
            $this->stopPropagation();

            $data = [
                MessageKey::ERROR => $throwable->getMessage(),
                'code' => $throwable->getCode(),
                'file' => $throwable->getFile(),
                'line' => $throwable->getLine(),
                'trace' => $throwable->getTraceAsString(),
            ];

            return $this->hyperfResponse
                ->json($data)
                ->withStatus(422);
        }

        return $response;
    }

    public function isValid(Throwable $throwable): bool
    {
        $validExceptions = [
            ValidationException::class,
            ForbiddenContractorChangesException::class,
            InvalidContractorStateException::class,
            InvalidContractStateException::class,
            InvalidFieldTypeException::class,
            InvalidFieldValueException::class,
            InvalidOrganizationStateException::class,
            FieldValueNotUniqueException::class,
            InvalidContractIdException::class,
            MedicalAccreditationWrongPeriodException::class,
            MissedRequiredFieldException::class,
            NameAlreadyTakenException::class,
            NotAllowedTariffTypeException::class,
            OrganizationDublicatedException::class,
            OrganizationRequisitesDublicatedException::class,
            MedicalAccreditationNotActivatedException::class,
            AgreementDublicatedException::class,
            ContractDublicatedException::class,
            ContractWrongPeriodException::class,
        ];

        return in_array(get_class($throwable), $validExceptions, true) || $throwable instanceof ValidationException;
    }
}
