<?php

namespace App\Nova;

use App\Features\Renditions\Enums\RenditionTypeEnum;
use App\Features\Renditions\Models\Rendition as ModelsRendition;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class Rendition extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Renditions\Models\Rendition>
     */
    public static $model = ModelsRendition::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
        'summary',
    ];

    /**
     * The relationships that should be eager loaded on index queries.
     *
     * @var array
     */
    public static $with = ['version'];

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
                BelongsTo::make('Version')
                    ->searchable()
                    ->readonly(),

                Select::make('Type')
                    ->options(RenditionTypeEnum::values())
                    ->rules('required'),

                Textarea::make('Summary')
                    ->rules('nullable', 'max:1000')
                    ->help('Summary of the rendition content'),
            ]),

            Panel::make('File Information', [
                Text::make('Cover Photo Path')
                    ->rules('nullable', 'max:500')
                    ->help('Path to the cover photo file'),

                Text::make('File Path')
                    ->rules('nullable', 'max:500')
                    ->help('Path to the rendition file'),

                Text::make('File Size')
                    ->onlyOnDetail()
                    ->help('Size of the rendition file'),
            ]),

            Panel::make('Status', [
                Boolean::make('Is Parsed')
                    ->help('Whether this rendition has been parsed'),

                Boolean::make('Is Current')
                    ->help('Whether this is the current active rendition'),
            ]),

            Panel::make('Content', [
                HasMany::make('Rendition Pages', 'renditionPages', RenditionPage::class)
                    ->collapsable(),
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
