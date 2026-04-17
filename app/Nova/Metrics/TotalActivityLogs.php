<?php

namespace App\Nova\Metrics;

use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\ValueResult;
use Spatie\Activitylog\Models\Activity;

class TotalActivityLogs extends DashboardValue
{
    public $icon = 'clipboard-document-list';

    /**
     * Calculate the value of the metric.
     */
    public function calculate(NovaRequest $request): ValueResult
    {
        return $this->result(Activity::count())
            ->format('0,0')
            ->allowZeroResult();
    }

    /**
     * Get the URI key for the metric.
     */
    public function uriKey(): string
    {
        return 'total-activity-logs';
    }
}
