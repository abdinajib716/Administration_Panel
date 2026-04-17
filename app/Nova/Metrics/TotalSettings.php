<?php

namespace App\Nova\Metrics;

use App\Models\AppSetting;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\ValueResult;

class TotalSettings extends DashboardValue
{
    public $icon = 'cog-6-tooth';

    /**
     * Calculate the value of the metric.
     */
    public function calculate(NovaRequest $request): ValueResult
    {
        return $this->result(AppSetting::count())
            ->format('0,0')
            ->allowZeroResult();
    }

    /**
     * Get the URI key for the metric.
     */
    public function uriKey(): string
    {
        return 'total-settings';
    }
}
