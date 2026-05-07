<?php

namespace App\Modules\Order\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin')) return true;
        return null;
    }

    public function viewAny(User $user): bool { return $user->can('view_orders'); }
    public function view(User $user, Order $order): bool
    {
        return $user->can('view_orders') && $user->company_id === $order->company_id;
    }
    public function create(User $user): bool { return $user->can('create_orders'); }
    public function update(User $user, Order $order): bool
    {
        return $user->can('edit_orders') && $user->company_id === $order->company_id;
    }
    public function delete(User $user, Order $order): bool
    {
        return $user->can('delete_orders') && $user->company_id === $order->company_id;
    }
    public function approve(User $user): bool { return $user->can('approve_orders'); }
    public function cancel(User $user): bool { return $user->can('cancel_orders'); }
}
