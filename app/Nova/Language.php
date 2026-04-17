<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Language extends Resource
{
    public static $group = 'Access Control';

    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\Language>
     */
    public static $model = \App\Models\Language::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'name', 'native_name', 'code',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @return array<int, \Laravel\Nova\Fields\Field>
     */
    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),

            Text::make('Flag')
                ->nullable()
                ->help('Short emoji or flag code, such as GB or SO.')
                ->rules('nullable', 'max:8'),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Native Name', 'native_name')
                ->nullable()
                ->rules('nullable', 'max:255'),

            Text::make('Code')
                ->sortable()
                ->rules('required', 'max:10')
                ->creationRules('unique:languages,code')
                ->updateRules('unique:languages,code,{{resourceId}}'),

            Select::make('Direction')
                ->options([
                    'ltr' => 'Left to right',
                    'rtl' => 'Right to left',
                ])
                ->displayUsingLabels()
                ->rules('required'),

            Boolean::make('Default', 'is_default')
                ->sortable(),

            Boolean::make('Active', 'is_active')
                ->sortable(),

            Code::make('Translations')
                ->json()
                ->nullable()
                ->hideFromIndex()
                ->help('Optional JSON translations for this locale.'),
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
