<?php

namespace App\Modules\Processing\Repositories;

use App\Models\ProcessingBatch;
use App\Modules\Shared\Repositories\BaseRepository;

class ProcessingBatchRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new ProcessingBatch());
    }

    public function getActiveBatches(): iterable
    {
        return $this->model->where('status', 'in_progress')
            ->with(['product', 'supervisor', 'rawMaterialIntake'])
            ->latest()
            ->get();
    }

    public function getCompletedBatches(): iterable
    {
        return $this->model->where('status', 'completed')
            ->with(['product', 'supervisor'])
            ->latest()
            ->get();
    }
}
