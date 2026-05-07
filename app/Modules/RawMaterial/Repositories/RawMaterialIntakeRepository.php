<?php

namespace App\Modules\RawMaterial\Repositories;

use App\Models\RawMaterialIntake;
use App\Modules\Shared\Repositories\BaseRepository;

class RawMaterialIntakeRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new RawMaterialIntake());
    }

    public function findByBatch(string $batchNumber): ?RawMaterialIntake
    {
        return $this->model->where('batch_number', $batchNumber)->first();
    }

    public function getPendingApprovals(): iterable
    {
        return $this->model->where('status', 'pending')->with(['supplier', 'product', 'warehouse'])->get();
    }

    public function getTodayIntakes(): iterable
    {
        return $this->model->whereDate('created_at', today())->with(['supplier', 'product'])->get();
    }
}
