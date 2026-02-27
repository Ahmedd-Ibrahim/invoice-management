<?php

namespace App\Domain\Invoices\Repositories;

use App\Models\Contract;

interface ContractRepositoryInterface
{
    public function findById(int $id): ?Contract;

    public function findActiveById(int $id): ?Contract;
}
