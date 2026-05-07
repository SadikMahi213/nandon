<?php

namespace App\Modules\Wastage\Repositories;

use App\Models\Wastage;
use App\Modules\Shared\Repositories\BaseRepository;

class WastageRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Wastage());
    }

    public function getByDateRange(string $from, string $to): iterable
    {
        return $this->model->whereBetween('created_at', [$from, $to])
            ->with(['product', 'warehouse', 'reporter'])
            ->latest()
            ->get();
    }

    public function getTotalWastageByProduct(int $productId, ?string $from = null, ?string $to = null): float
    {
        $query = $this->model->where('product_id', $productId)->where('status', 'approved');
        if ($from && $to) {
            $query->whereBetween('created_at', [$from, $to]);
        }
        return $query->sum('quantity');
    }
}
