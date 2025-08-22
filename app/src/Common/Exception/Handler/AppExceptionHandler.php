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

namespace Common\Exception\Handler;

use Throwable;
use Common\Constants\MessageKey;
use Psr\Http\Message\ResponseInterface;
use Hyperf\ExceptionHandler\ExceptionHandler;
use Application\Exception\InvalidStatusException;
use Application\Exception\DBItemNotFoundException;
use Application\Exception\FieldNotExpectedException;
use Application\Exception\EnvParameterNotFoundException;
use Application\Exception\FailedOnDBQueryProcessingException;
use Hyperf\HttpServer\Contract\ResponseInterface as HyperfResponse;

class AppExceptionHandler extends ExceptionHandler
{
    public function __construct(
        protected HyperfResponse $hyperfResponse
    ) {
    }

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
            ->withStatus(500);
    }

    public function isValid(Throwable $throwable): bool
    {
        $validExceptions = [
            InvalidStatusException::class,
            DBItemNotFoundException::class,
            EnvParameterNotFoundException::class,
            FailedOnDBQueryProcessingException::class,
            FieldNotExpectedException::class,
        ];

        return in_array(get_class($throwable), $validExceptions, true);
    }
}
