<?php

namespace App\Modules\RawMaterial\Policies;

use App\Models\User;
use App\Models\RawMaterialIntake;

class RawMaterialPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool { return $user->can('view_raw_material'); }
    public function view(User $user, RawMaterialIntake $intake): bool
    {
        return $user->can('view_raw_material') && $user->company_id === $intake->company_id;
    }
    public function create(User $user): bool { return $user->can('create_raw_material'); }
    public function update(User $user, RawMaterialIntake $intake): bool
    {
        return $user->can('edit_raw_material') && $user->company_id === $intake->company_id;
    }
    public function delete(User $user, RawMaterialIntake $intake): bool
    {
        return $user->can('delete_raw_material') && $user->company_id === $intake->company_id;
    }
    public function approve(User $user): bool { return $user->can('approve_raw_material'); }
}
