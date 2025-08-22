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

use Adapter\MongoDBAdapter;
use Adapter\RabbitMQAdapter;
use Adapter\Interface\MongoDBAdapterInterface;
use Application\Repositories\TariffRepository;
use Adapter\Interface\RabbitMQAdapterInterface;
use Domain\Repository\TariffRepositoryInterface;
use Application\Repositories\PaymentTypeRepository;
use Application\Repositories\OrganizationRepository;
use Domain\Repository\PaymentTypeRepositoryInterface;
use Application\Repositories\ContractorTypeRepository;
use Domain\Repository\OrganizationRepositoryInterface;
use Domain\Repository\ContractorTypeRepositoryInterface;
use Application\Repositories\TariffPaymentTypeRepository;
use Domain\Repository\TariffPaymentTypeRepositoryInterface;

return [
    MongoDBAdapterInterface::class => MongoDBAdapter::class,
    RabbitMQAdapterInterface::class => RabbitMQAdapter::class,
    ContractorTypeRepositoryInterface::class => ContractorTypeRepository::class,
    OrganizationRepositoryInterface::class => OrganizationRepository::class,
    PaymentTypeRepositoryInterface::class => PaymentTypeRepository::class,
    TariffRepositoryInterface::class => TariffRepository::class,
    TariffPaymentTypeRepositoryInterface::class => TariffPaymentTypeRepository::class
];
