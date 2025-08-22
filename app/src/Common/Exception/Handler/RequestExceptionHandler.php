<?php

declare(strict_types=1);

namespace Common\Exception\Handler;

use Throwable;
use Common\Constants\MessageKey;
use Psr\Http\Message\MessageInterface;
use Psr\Http\Message\ResponseInterface;
use Hyperf\ExceptionHandler\ExceptionHandler;
use Application\Exception\MissedRequiredFieldException;
use Application\Exception\InvalidRequestParameterTypeException;
use Application\Exception\InvalidRequestParameterValueException;
use Application\Exception\InvalidStateChangingOperationException;
use Hyperf\HttpServer\Contract\ResponseInterface as HyperfResponse;

class RequestExceptionHandler extends ExceptionHandler
{
    public function __construct(
        protected HyperfResponse $hyperfResponse
    ) {}

    public function handle(Throwable $throwable, ResponseInterface $response): ResponseInterface
    {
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
            ->withStatus(400);
    }

    public function isValid(Throwable $throwable): bool
    {
        $validExceptions = [
            InvalidRequestParameterTypeException::class,
            InvalidRequestParameterValueException::class,
            InvalidStateChangingOperationException::class,
            MissedRequiredFieldException::class,
        ];

        return in_array(get_class($throwable), $validExceptions, true);
    }
}
