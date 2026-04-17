<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MorphTo;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class ActivityLog extends Resource
{
    public static $group = 'Access Control';

    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\Spatie\Activitylog\Models\Activity>
     */
    public static $model = \Spatie\Activitylog\Models\Activity::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'description';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'log_name', 'description', 'event',
    ];

    public static function label()
    {
        return 'Activity Logs';
    }

    public static function singularLabel()
    {
        return 'Activity Log';
    }

    /**
     * Get the fields displayed by the resource.
     *
     * @return array<int, \Laravel\Nova\Fields\Field>
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Text::make('Type', 'log_name')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Activity', 'description')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Event')
                ->sortable()
                ->nullable(),

            MorphTo::make('Subject')
                ->types([
                    AppSetting::class,
                    Language::class,
                    Permission::class,
                    Role::class,
                    User::class,
                ])
                ->nullable(),

            MorphTo::make('User', 'causer')
                ->types([
                    User::class,
                ])
                ->nullable(),

            Code::make('Properties')
                ->json()
                ->hideFromIndex()
                ->nullable(),

            DateTime::make('Date', 'created_at')
                ->sortable()
                ->exceptOnForms(),
        ];
    }

    /**
     * Get the cards available for the resource.
     *
     * @return array<int, \Laravel\Nova\Card>
     */
    public function cards(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @return array<int, \Laravel\Nova\Filters\Filter>
     */
    public function filters(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @return array<int, \Laravel\Nova\Lenses\Lens>
     */
    public function lenses(NovaRequest $request): array
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @return array<int, \Laravel\Nova\Actions\Action>
     */
    public function actions(NovaRequest $request): array
    {
        return [];
    }
}
