<?php

namespace App\Modules\DuePayment\Listeners;

use App\Modules\DuePayment\Events\PaymentApproved;
use App\Models\Customer;
use Illuminate\Support\Facades\Log;

class UpdateDealerDue
{
    public function handle(PaymentApproved $event): void
    {
        $payment = $event->payment;
        $customer = Customer::find($payment->customer_id);

        if ($customer) {
            $customer->decrement('total_due', $payment->amount);
            $customer->increment('total_payments', $payment->amount);
            $customer->current_balance = $customer->total_purchases - $customer->total_payments;
            $customer->save();

            Log::info('Dealer due updated after payment', [
                'customer' => $customer->name,
                'payment' => $payment->amount,
                'remaining_due' => $customer->total_due,
            ]);
        }
    }
}
