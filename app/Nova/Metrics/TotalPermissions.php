<?php

namespace App\Nova\Metrics;

use App\Models\Permission;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\ValueResult;

class TotalPermissions extends DashboardValue
{
    public $icon = 'key';

    /**
     * Calculate the value of the metric.
     */
    public function calculate(NovaRequest $request): ValueResult
    {
        return $this->result(Permission::count())
            ->format('0,0')
            ->allowZeroResult();
    }

    /**
     * Get the URI key for the metric.
     */
    public function uriKey(): string
    {
        return 'total-permissions';
    }
}
