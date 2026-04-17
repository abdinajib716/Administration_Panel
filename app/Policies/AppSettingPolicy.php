<?php

namespace App\Policies;

use App\Policies\Concerns\AuthorizesCrudPermissions;

class AppSettingPolicy
{
    use AuthorizesCrudPermissions;

    protected string $permissionKey = 'settings';
}
