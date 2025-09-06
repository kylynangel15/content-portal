<?php

namespace App\Nova;

use App\Features\Roles\Models\Role as ModelsRole;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Role extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Roles\Models\Role>
     */
    public static $model = ModelsRole::class;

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
        'guard_name',
    ];

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = 'User Management';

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

            Panel::make('Role Information', [
                Text::make('Name')
                    ->sortable()
                    ->rules('required', 'max:255')
                    ->help('Name of the role'),

                Text::make('Guard Name')
                    ->sortable()
                    ->rules('required', 'max:255')
                    ->default('web')
                    ->help('Guard name for this role'),
            ]),

            Panel::make('Permissions', [
                BelongsToMany::make('Permissions')
                    ->searchable()
                    ->help('Permissions assigned to this role'),
            ]),

            Panel::make('Assignments', [
                BelongsToMany::make('Users')
                    ->searchable()
                    ->collapsable()
                    ->help('Users assigned to this role'),

                BelongsToMany::make('Publications')
                    ->searchable()
                    ->collapsable()
                    ->help('Publications this role has access to'),

                BelongsToMany::make('Collections')
                    ->searchable()
                    ->collapsable()
                    ->help('Collections this role has access to'),

                BelongsToMany::make('Organizations')
                    ->searchable()
                    ->collapsable()
                    ->help('Organizations this role is associated with'),
            ]),

            Panel::make('Timestamps', [
                DateTime::make('Created At')
                    ->onlyOnDetail(),

                DateTime::make('Updated At')
                    ->onlyOnDetail(),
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
