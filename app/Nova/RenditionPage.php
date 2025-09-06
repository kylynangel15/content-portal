<?php

namespace App\Nova;

use App\Features\Renditions\Models\RenditionPage as ModelsRenditionPage;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class RenditionPage extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Renditions\Models\RenditionPage>
     */
    public static $model = ModelsRenditionPage::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'page_number';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
        'page_number',
        'content_value',
    ];

    /**
     * The relationships that should be eager loaded on index queries.
     *
     * @var array
     */
    public static $with = ['rendition'];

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

            Panel::make('Page Information', [
                BelongsTo::make('Rendition')
                    ->searchable()
                    ->readonly(),

                Number::make('Page Number')
                    ->sortable()
                    ->rules('required', 'integer', 'min:1')
                    ->help('The page number within the rendition'),

                Number::make('Width')
                    ->rules('nullable', 'numeric', 'min:0')
                    ->help('Width of the page in pixels'),

                Number::make('Height')
                    ->rules('nullable', 'numeric', 'min:0')
                    ->help('Height of the page in pixels'),
            ]),

            Panel::make('Content', [
                Textarea::make('Content Value')
                    ->rules('nullable')
                    ->help('Extracted text content from this page')
                    ->rows(10),

                Text::make('Original File Path')
                    ->rules('nullable', 'max:500')
                    ->help('Path to the original page file'),

                Text::make('Converted File Path')
                    ->rules('nullable', 'max:500')
                    ->help('Path to the converted page file'),
            ]),

            Panel::make('Assets', [
                HasMany::make('Rendition Assets', 'renditionAssets', RenditionAsset::class)
                    ->collapsable()
                    ->help('Assets associated with this page'),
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
