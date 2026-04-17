<?php

namespace App\Policies;

use App\Policies\Concerns\AuthorizesCrudPermissions;

class ActivityPolicy
{
    use AuthorizesCrudPermissions;

    protected string $permissionKey = 'activity-logs';
}
