<?php

namespace App\Policies\Concerns;

use App\Models\User;

trait AuthorizesCrudPermissions
{
    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'view');
    }

    public function view(User $user): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user): bool
    {
        return $this->allows($user, 'delete');
    }

    public function restore(User $user): bool
    {
        return $this->allows($user, 'update');
    }

    public function forceDelete(User $user): bool
    {
        return $this->allows($user, 'delete');
    }

    protected function allows(User $user, string $action): bool
    {
        return $user->hasRole('Super Admin')
            || $user->can($this->permissionKey.'.'.$action);
    }
}
