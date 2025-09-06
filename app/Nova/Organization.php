<?php

namespace App\Nova;

use App\Features\Organizations\Models\Organization as ModelsOrganization;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class Organization extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Organizations\Models\Organization>
     */
    public static $model = ModelsOrganization::class;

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
        'id',
        'name',
        'description',
        'slug',
    ];

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = 'Organization Management';

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            ID::make()->sortable(),

            Panel::make('Basic Information', [
                Text::make('Name')
                    ->sortable()
                    ->rules('required', 'max:255'),

                Text::make('Slug')
                    ->onlyOnDetail()
                    ->help('Auto-generated from name'),

                Textarea::make('Description')
                    ->rules('nullable', 'max:1000'),
            ]),

            Panel::make('Timestamps', [
                DateTime::make('Created At')
                    ->onlyOnDetail(),

                DateTime::make('Updated At')
                    ->onlyOnDetail(),

                DateTime::make('Deleted At')
                    ->onlyOnDetail()
                    ->help('Soft delete timestamp'),
            ]),

            Panel::make('Relationships', [
                BelongsToMany::make('Users')
                    ->fields(function () {
                        return [
                            \Laravel\Nova\Fields\Boolean::make('Is Admin'),
                        ];
                    })
                    ->searchable()
                    ->collapsable(),

                BelongsToMany::make('Admins', 'admins', User::class)
                    ->searchable()
                    ->collapsable()
                    ->readonly(),

                BelongsToMany::make('Roles')
                    ->searchable()
                    ->collapsable(),

                BelongsToMany::make('Collections')
                    ->searchable()
                    ->collapsable(),
            ]),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function cards(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function filters(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function lenses(NovaRequest $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function actions(NovaRequest $request)
    {
        return [];
    }
}
