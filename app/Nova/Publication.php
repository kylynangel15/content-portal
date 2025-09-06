<?php

namespace App\Nova;

use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Enums\PublicationTypeEnum;
use App\Features\Publications\Models\Publication as ModelsPublication;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\HasOne;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Image;
use Laravel\Nova\Fields\MorphMany;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class Publication extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Publications\Models\Publication>
     */
    public static $model = ModelsPublication::class;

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
        'publication_no',
        'title',
        'description',
    ];

    /**
     * The relationships that should be eager loaded on index queries.
     *
     * @var array
     */
    public static $with = ['docType', 'currentVersion'];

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
                Text::make('Publication No')
                    ->sortable()
                    ->rules(['required', 'max:255']),

                Text::make('Title')
                    ->sortable()
                    ->rules(['required', 'max:255']),

                Text::make('Slug')
                    ->onlyOnDetail(),

                Textarea::make('Description')
                    ->rules(['nullable', 'max:1000']),

                BelongsTo::make('DocType')
                    ->searchable(),
            ]),

            Panel::make('Publication Settings', [
                Select::make('Type')
                    ->options(PublicationTypeEnum::values())
                    ->hideWhenUpdating()
                    ->rules(['required']),

                Select::make('Status')
                    ->options(PublicationStatusEnum::values())
                    ->rules(['required']),

                Boolean::make('Private')
                    ->help('When enabled, this publication will be private'),

                Text::make('Link')
                    ->rules(['nullable', 'url']),

                Text::make('Custom Cover Photo Path')
                    ->rules(['nullable', 'max:255'])
                    ->help('Path to custom cover photo'),
            ]),

            Panel::make('Versions & Content', [
                HasMany::make('Versions')
                    ->collapsable(),

                HasOne::make('Current Version', 'currentVersion', Version::class)
                    ->nullable(),
            ]),

            Panel::make('Relationships', [
                BelongsToMany::make('Collections')
                    ->searchable()
                    ->collapsable(),

                BelongsToMany::make('Watermarks')
                    ->searchable()
                    ->collapsable(),

                BelongsToMany::make('Roles')
                    ->searchable()
                    ->collapsable(),

                BelongsToMany::make('Associated Publications', 'associatedPublications', Publication::class)
                    ->searchable()
                    ->collapsable(),

                MorphMany::make('Favorites')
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
