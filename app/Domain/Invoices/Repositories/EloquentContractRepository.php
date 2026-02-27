<?php

namespace App\Domain\Invoices\Repositories;

use App\Domain\Invoices\Enums\ContractStatus;
use App\Models\Contract;

class EloquentContractRepository implements ContractRepositoryInterface
{
    public function findById(int $id): ?Contract
    {
        return Contract::query()->find($id);
    }

    public function findActiveById(int $id): ?Contract
    {
        return Contract::query()
            ->where('id', $id)
            ->where('status', ContractStatus::ACTIVE)
            ->first();
    }
}
