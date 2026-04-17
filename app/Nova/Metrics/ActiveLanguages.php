<?php

namespace App\Nova\Metrics;

use App\Models\Language;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\ValueResult;

class ActiveLanguages extends DashboardValue
{
    public $icon = 'language';

    /**
     * Calculate the value of the metric.
     */
    public function calculate(NovaRequest $request): ValueResult
    {
        return $this->result(Language::where('is_active', true)->count())
            ->format('0,0')
            ->allowZeroResult();
    }

    /**
     * Get the URI key for the metric.
     */
    public function uriKey(): string
    {
        return 'active-languages';
    }
}
