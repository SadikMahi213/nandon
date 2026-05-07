<?php

namespace App\Modules\Delivery\Policies;

use App\Models\User;
use App\Models\Delivery;

class DeliveryPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin')) return true;
        return null;
    }

    public function viewAny(User $user): bool { return $user->can('view_deliveries'); }
    public function view(User $user, Delivery $delivery): bool
    {
        return $user->can('view_deliveries') && $user->company_id === $delivery->company_id;
    }
    public function create(User $user): bool { return $user->can('create_deliveries'); }
    public function update(User $user, Delivery $delivery): bool
    {
        return $user->can('edit_deliveries') && $user->company_id === $delivery->company_id;
    }
    public function delete(User $user, Delivery $delivery): bool
    {
        return $user->can('delete_deliveries') && $user->company_id === $delivery->company_id;
    }
    public function verify(User $user): bool { return $user->can('verify_deliveries'); }
    public function cancel(User $user): bool { return $user->can('cancel_deliveries'); }
}
