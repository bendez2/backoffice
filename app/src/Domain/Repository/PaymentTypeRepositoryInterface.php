<?php

namespace Domain\Repository;


use Application\DTO\PaymentTypeDTO;

interface PaymentTypeRepositoryInterface
{
    public function getAll(): array;

    public function getById(string $id): ?PaymentTypeDTO;

}