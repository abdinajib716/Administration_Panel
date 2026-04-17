<?php

namespace App\Policies;

use App\Policies\Concerns\AuthorizesCrudPermissions;

class LanguagePolicy
{
    use AuthorizesCrudPermissions;

    protected string $permissionKey = 'languages';
}
