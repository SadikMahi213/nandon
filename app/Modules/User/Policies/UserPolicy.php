<?php

namespace App\Modules\User\Policies;

use App\Models\User;

class UserPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('view_users');
    }

    public function view(User $user, User $model): bool
    {
        return $user->can('view_users') && $user->company_id === $model->company_id;
    }

    public function create(User $user): bool
    {
        return $user->can('create_users');
    }

    public function update(User $user, User $model): bool
    {
        return $user->can('edit_users') && $user->company_id === $model->company_id;
    }

    public function delete(User $user, User $model): bool
    {
        return $user->can('delete_users') && $user->company_id === $model->company_id;
    }
}
