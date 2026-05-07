<?php

namespace App\Modules\DuePayment\Services;

use App\Models\Payment;
use App\Models\Customer;
use App\Models\Order;
use App\Modules\DuePayment\Repositories\PaymentRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private PaymentRepository $repository
    ) {}

    public function recordPayment(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::lockForUpdate()->findOrFail($data['customer_id']);

            $data['payment_number'] = $this->generatePaymentNumber();
            $data['received_by'] = Auth::id();
            $data['previous_due'] = $customer->total_due;

            $payment = $this->repository->create($data);

            if ($payment->status === 'approved') {
                $this->applyPayment($payment, $customer);
            }

            return $payment->fresh(['customer', 'receiver']);
        });
    }

    public function approvePayment(int $id): Payment
    {
        return DB::transaction(function () use ($id) {
            $payment = $this->repository->findOrFail($id);
            $customer = Customer::lockForUpdate()->findOrFail($payment->customer_id);

            $payment->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            $this->applyPayment($payment, $customer);

            return $payment->fresh();
        });
    }

    private function applyPayment(Payment $payment, Customer $customer): void
    {
        $customer->decrement('total_due', $payment->amount);
        $customer->increment('total_payments', $payment->amount);
        $customer->current_balance = $customer->total_purchases - $customer->total_payments;
        $customer->save();

        if ($payment->order_id) {
            $order = Order::find($payment->order_id);
            if ($order) {
                $order->increment('paid_amount', $payment->amount);
                $order->decrement('due_amount', $payment->amount);

                if ($order->due_amount <= 0) {
                    $order->update(['payment_status' => 'paid']);
                } else {
                    $order->update(['payment_status' => 'partial']);
                }
            }
        }
    }

    public function getCustomerDue(int $customerId): float
    {
        $customer = Customer::findOrFail($customerId);
        return $customer->total_due;
    }

    private function generatePaymentNumber(): string
    {
        return 'PAY-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }
}
