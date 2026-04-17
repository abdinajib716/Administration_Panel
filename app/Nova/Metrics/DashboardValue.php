<?php

namespace App\Nova\Metrics;

use Laravel\Nova\Metrics\Value;
use Laravel\Nova\Nova;

abstract class DashboardValue extends Value
{
    /**
     * Get the ranges available for the metric.
     *
     * @return array<string, string>
     */
    public function ranges(): array
    {
        return [
            'ALL' => Nova::__('All Time'),
        ];
    }
}
