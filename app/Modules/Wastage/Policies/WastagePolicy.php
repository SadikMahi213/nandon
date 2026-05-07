<?php

namespace App\Modules\Wastage\Policies;

use App\Models\User;
use App\Models\Wastage;

class WastagePolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin')) return true;
        return null;
    }

    public function viewAny(User $user): bool { return $user->can('view_wastage'); }
    public function view(User $user, Wastage $wastage): bool
    {
        return $user->can('view_wastage') && $user->company_id === $wastage->company_id;
    }
    public function create(User $user): bool { return $user->can('report_wastage'); }
    public function update(User $user, Wastage $wastage): bool
    {
        return $user->can('report_wastage') && $user->company_id === $wastage->company_id;
    }
    public function delete(User $user, Wastage $wastage): bool
    {
        return $user->can('delete_wastage') && $user->company_id === $wastage->company_id;
    }
    public function approve(User $user): bool { return $user->can('approve_wastage'); }
}
