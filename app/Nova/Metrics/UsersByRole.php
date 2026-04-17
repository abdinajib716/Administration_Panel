<?php

namespace App\Nova\Metrics;

use App\Models\Role;
use App\Models\User;
use DateTimeInterface;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Partition;
use Laravel\Nova\Metrics\PartitionResult;

class UsersByRole extends Partition
{
    /**
     * Calculate the value of the metric.
     */
    public function calculate(NovaRequest $request): PartitionResult
    {
        $usersByRole = Role::query()
            ->withCount('users')
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Role $role) => [$role->name => $role->users_count])
            ->all();

        $unassignedUsers = User::whereDoesntHave('roles')->count();

        if ($unassignedUsers > 0) {
            $usersByRole['No Role'] = $unassignedUsers;
        }

        return $this->result($usersByRole);
    }

    /**
     * Determine the amount of time the results of the metric should be cached.
     */
    public function cacheFor(): DateTimeInterface|null
    {
        return now()->addMinutes(5);
    }

    /**
     * Get the URI key for the metric.
     */
    public function uriKey(): string
    {
        return 'users-by-role';
    }
}
