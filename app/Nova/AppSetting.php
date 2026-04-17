<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class AppSetting extends Resource
{
    public static $group = 'Access Control';

    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\AppSetting>
     */
    public static $model = \App\Models\AppSetting::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'label';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'key', 'label', 'group', 'value',
    ];

    public static function label()
    {
        return 'Settings';
    }

    public static function singularLabel()
    {
        return 'Setting';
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

            Select::make('Group')
                ->options([
                    'general' => 'General Settings',
                    'email' => 'Email Configuration',
                ])
                ->displayUsingLabels()
                ->sortable()
                ->rules('required', 'in:general,email'),

            Text::make('Label')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Key')
                ->sortable()
                ->rules('required', 'max:255')
                ->creationRules('unique:app_settings,key')
                ->updateRules('unique:app_settings,key,{{resourceId}}'),

            Select::make('Type')
                ->options([
                    'text' => 'Text',
                    'textarea' => 'Textarea',
                    'password' => 'Password',
                    'email' => 'Email',
                    'url' => 'URL',
                    'boolean' => 'Boolean',
                    'image' => 'Image path',
                ])
                ->displayUsingLabels()
                ->rules('required'),

            Textarea::make('Value')
                ->alwaysShow()
                ->hideFromIndex()
                ->nullable(),

            Text::make('Value', fn () => str($this->value)->limit(80))
                ->onlyOnIndex(),

            Textarea::make('Description')
                ->alwaysShow()
                ->nullable()
                ->hideFromIndex(),

            Boolean::make('Public', 'is_public')
                ->sortable(),

            Number::make('Sort Order', 'sort_order')
                ->min(0)
                ->step(1)
                ->sortable(),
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
