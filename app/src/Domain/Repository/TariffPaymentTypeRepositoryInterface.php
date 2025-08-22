<?php

namespace Domain\Repository;

use Application\DTO\TariffPaymentTypeDTO;

interface TariffPaymentTypeRepositoryInterface
{
    public function getAll(): array;
    public function getById(string $id): ?TariffPaymentTypeDTO;
}