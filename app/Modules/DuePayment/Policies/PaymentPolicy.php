<?php

namespace App\Modules\DuePayment\Policies;

use App\Models\User;
use App\Models\Payment;

class PaymentPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin')) return true;
        return null;
    }

    public function viewAny(User $user): bool { return $user->can('view_payments'); }
    public function view(User $user, Payment $payment): bool
    {
        return $user->can('view_payments') && $user->company_id === $payment->company_id;
    }
    public function create(User $user): bool { return $user->can('create_payments'); }
    public function update(User $user, Payment $payment): bool
    {
        return $user->can('edit_payments') && $user->company_id === $payment->company_id;
    }
    public function delete(User $user, Payment $payment): bool
    {
        return $user->can('delete_payments') && $user->company_id === $payment->company_id;
    }
    public function approve(User $user): bool { return $user->can('approve_payments'); }
}
