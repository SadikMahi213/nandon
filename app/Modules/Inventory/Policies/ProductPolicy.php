<?php

namespace App\Modules\Inventory\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin')) return true;
        return null;
    }

    public function viewAny(User $user): bool { return $user->can('view_products'); }
    public function view(User $user, Product $product): bool
    {
        return $user->can('view_products') && $user->company_id === $product->company_id;
    }
    public function create(User $user): bool { return $user->can('create_products'); }
    public function update(User $user, Product $product): bool
    {
        return $user->can('edit_products') && $user->company_id === $product->company_id;
    }
    public function delete(User $user, Product $product): bool
    {
        return $user->can('delete_products') && $user->company_id === $product->company_id;
    }
}
