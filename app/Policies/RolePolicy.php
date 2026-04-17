<?php

namespace App\Policies;

use App\Policies\Concerns\AuthorizesCrudPermissions;

class RolePolicy
{
    use AuthorizesCrudPermissions;

    protected string $permissionKey = 'roles';
}
