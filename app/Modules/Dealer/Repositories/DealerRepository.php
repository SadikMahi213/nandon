<?php

namespace App\Modules\Dealer\Repositories;

use App\Models\Customer;
use App\Modules\Shared\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class DealerRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Customer());
    }

    public function getActiveDealers(): iterable
    {
        return $this->model->where('is_active', true)
            ->where('type', 'dealer')
            ->orderBy('name')
            ->get();
    }

    public function getDealersWithDue(): iterable
    {
        return $this->model->where('total_due', '>', 0)
            ->where('is_active', true)
            ->orderByDesc('total_due')
            ->get();
    }

    public function searchDealers(string $query): LengthAwarePaginator
    {
        return $this->model
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%")
                  ->orWhere('code', 'like', "%{$query}%");
            })
            ->paginate(15);
    }

    public function updateBalance(int $id, float $amount, string $type = 'add'): Customer
    {
        $dealer = $this->findOrFail($id);
        if ($type === 'add') {
            $dealer->increment('current_balance', $amount);
            $dealer->increment('total_purchases', $amount);
        } else {
            $dealer->decrement('current_balance', $amount);
            $dealer->increment('total_payments', $amount);
        }
        $dealer->calculateDue();
        return $dealer->fresh();
    }
}
