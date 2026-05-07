<?php

namespace App\Modules\DuePayment\Repositories;

use App\Models\Payment;
use App\Modules\Shared\Repositories\BaseRepository;

class PaymentRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct(new Payment());
    }

    public function getPendingApprovals(): iterable
    {
        return $this->model->where('status', 'pending')
            ->with(['customer', 'receiver'])
            ->latest()
            ->get();
    }

    public function getTodayCollections(): iterable
    {
        return $this->model->whereDate('payment_date', today())
            ->where('status', 'approved')
            ->with(['customer'])
            ->get();
    }

    public function getPaymentsByCustomer(int $customerId): iterable
    {
        return $this->model->where('customer_id', $customerId)
            ->latest()
            ->get();
    }
}
