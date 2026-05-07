<?php

namespace App\Modules\Delivery\Repositories;

use App\Models\Delivery;
use App\Modules\Shared\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class DeliveryRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Delivery());
    }

    public function getPendingDeliveries(): iterable
    {
        return $this->model->whereIn('status', ['pending', 'loading'])
            ->with(['order', 'customer', 'items.product'])
            ->latest()
            ->get();
    }

    public function getTodayDeliveries(): iterable
    {
        return $this->model->whereDate('delivery_date', today())
            ->with(['order', 'customer', 'driver'])
            ->latest()
            ->get();
    }

    public function getInTransit(): iterable
    {
        return $this->model->where('status', 'in_transit')
            ->with(['order', 'customer', 'driver'])
            ->get();
    }
}
