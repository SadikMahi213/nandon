<?php

namespace App\Modules\Dealer\Policies;

use App\Models\User;
use App\Models\Customer;

class DealerPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin')) return true;
        return null;
    }

    public function viewAny(User $user): bool { return $user->can('view_customers'); }
    public function view(User $user, Customer $customer): bool
    {
        return $user->can('view_customers') && $user->company_id === $customer->company_id;
    }
    public function create(User $user): bool { return $user->can('create_customers'); }
    public function update(User $user, Customer $customer): bool
    {
        return $user->can('edit_customers') && $user->company_id === $customer->company_id;
    }
    public function delete(User $user, Customer $customer): bool
    {
        return $user->can('delete_customers') && $user->company_id === $customer->company_id;
    }
}
