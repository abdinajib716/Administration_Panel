<?php

namespace App\Policies;

use App\Policies\Concerns\AuthorizesCrudPermissions;

class UserPolicy
{
    use AuthorizesCrudPermissions;

    protected string $permissionKey = 'users';
}
