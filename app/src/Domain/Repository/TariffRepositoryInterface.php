<?php

namespace Domain\Repository;


use Application\DTO\TariffDTO;

interface TariffRepositoryInterface
{
    public function getAll(): array;

    public function getById(string $id): ?TariffDTO;

}