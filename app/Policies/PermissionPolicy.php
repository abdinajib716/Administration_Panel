<?php

namespace App\Policies;

use App\Policies\Concerns\AuthorizesCrudPermissions;

class PermissionPolicy
{
    use AuthorizesCrudPermissions;

    protected string $permissionKey = 'permissions';
}
