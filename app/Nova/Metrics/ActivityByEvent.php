<?php

namespace App\Nova\Metrics;

use DateTimeInterface;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Partition;
use Laravel\Nova\Metrics\PartitionResult;
use Spatie\Activitylog\Models\Activity;

class ActivityByEvent extends Partition
{
    /**
     * Calculate the value of the metric.
     */
    public function calculate(NovaRequest $request): PartitionResult
    {
        $events = Activity::query()
            ->selectRaw("coalesce(event, 'activity') as event_name, count(*) as aggregate")
            ->groupBy('event_name')
            ->orderBy('event_name')
            ->pluck('aggregate', 'event_name')
            ->all();

        return $this->result($events);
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
        return 'activity-by-event';
    }
}
