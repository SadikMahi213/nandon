<?php

namespace App\Modules\Order\Repositories;

use App\Models\Order;
use App\Modules\Shared\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Order());
    }

    public function getPendingOrders(): iterable
    {
        return $this->model->whereIn('status', ['pending', 'confirmed'])
            ->with(['customer', 'items.product'])
            ->latest()
            ->get();
    }

    public function getTodayOrders(): iterable
    {
        return $this->model->whereDate('created_at', today())
            ->with(['customer'])
            ->latest()
            ->get();
    }

    public function getOrdersByCustomer(int $customerId): iterable
    {
        return $this->model->where('customer_id', $customerId)
            ->with(['items.product'])
            ->latest()
            ->get();
    }

    public function searchOrders(string $query): LengthAwarePaginator
    {
        return $this->model
            ->where('order_number', 'like', "%{$query}%")
            ->orWhereHas('customer', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('phone', 'like', "%{$query}%");
            })
            ->with(['customer'])
            ->paginate(15);
    }
}
