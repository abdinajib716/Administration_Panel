<?php

namespace App\Nova\Metrics;

use DateTimeInterface;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\MetricTableRow;
use Laravel\Nova\Metrics\Table;
use Spatie\Activitylog\Models\Activity;

class RecentActivity extends Table
{
    /**
     * Calculate the value of the metric.
     *
     * @return array<int, MetricTableRow>
     */
    public function calculate(NovaRequest $request): array
    {
        return Activity::query()
            ->with('causer')
            ->latest()
            ->limit(6)
            ->get()
            ->map(function (Activity $activity) {
                $causer = $activity->causer?->name ?? 'System';
                $event = $activity->event ?: 'activity';
                $date = $activity->created_at?->diffForHumans() ?? 'unknown time';
                $subject = $activity->subject_type ? class_basename($activity->subject_type) : 'Activity';

                return MetricTableRow::make()
                    ->icon($this->iconForEvent($event))
                    ->iconClass($this->iconClassForEvent($event))
                    ->title("{$subject} {$activity->description}")
                    ->subtitle("{$event} by {$causer} - {$date}")
                    ->actions(fn () => [
                        [
                            'name' => 'View Activity',
                            'path' => "/resources/activity-logs/{$activity->id}",
                        ],
                    ]);
            })
            ->all();
    }

    /**
     * Determine the amount of time the results of the metric should be cached.
     */
    public function cacheFor(): DateTimeInterface|null
    {
        return null;
    }

    /**
     * Choose an icon for the event type.
     */
    private function iconForEvent(string $event): string
    {
        return match ($event) {
            'created' => 'plus-circle',
            'updated' => 'pencil-square',
            'deleted' => 'trash',
            default => 'clock',
        };
    }

    /**
     * Choose an icon color for the event type.
     */
    private function iconClassForEvent(string $event): string
    {
        return match ($event) {
            'created' => 'text-green-500',
            'updated' => 'text-blue-500',
            'deleted' => 'text-red-500',
            default => 'text-gray-400',
        };
    }
}
