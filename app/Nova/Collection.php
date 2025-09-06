<?php

namespace App\Nova;

use App\Features\Collections\Models\Collection as ModelsCollection;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MorphMany;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class Collection extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Collections\Models\Collection>
     */
    public static $model = ModelsCollection::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'title';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
        'title',
        'description',
    ];

    /**
     * The relationships that should be eager loaded on index queries.
     *
     * @var array
     */
    public static $with = ['creator', 'organizations', 'roles'];

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = 'Content Management';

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
                Text::make('Title')
                    ->sortable()
                    ->rules('required', 'max:255'),

                Textarea::make('Description')
                    ->rules('nullable', 'max:1000'),

                Select::make('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->rules('required'),

                BelongsTo::make('Creator', 'creator', User::class)
                    ->searchable()
                    ->readonly(),
            ]),

            Panel::make('Access Control', [
                BelongsToMany::make('Organizations')
                    ->searchable()
                    ->help('Organizations that have access to this collection'),

                BelongsToMany::make('Roles')
                    ->searchable()
                    ->help('Roles that have access to this collection'),

                BelongsToMany::make('Users')
                    ->searchable()
                    ->collapsable()
                    ->help('Individual users with access to this collection'),
            ]),

            Panel::make('Content', [
                BelongsToMany::make('Publications')
                    ->searchable()
                    ->collapsable()
                    ->help('Publications included in this collection'),

                BelongsToMany::make('Covers', 'covers', Publication::class)
                    ->searchable()
                    ->collapsable()
                    ->help('Publications used as covers for this collection'),
            ]),

            Panel::make('Interactions', [
                MorphMany::make('Favorites')
                    ->collapsable()
                    ->help('Users who have favorited this collection'),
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
