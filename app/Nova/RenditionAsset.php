<?php

namespace App\Nova;

use App\Features\Renditions\Models\RenditionAsset as ModelsRenditionAsset;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class RenditionAsset extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Renditions\Models\RenditionAsset>
     */
    public static $model = ModelsRenditionAsset::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'file_name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
        'file_name',
        'file_path',
        'asset_type',
    ];

    /**
     * The relationships that should be eager loaded on index queries.
     *
     * @var array
     */
    public static $with = ['renditionPage'];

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

            Panel::make('Asset Information', [
                BelongsTo::make('Rendition Page', 'renditionPage', RenditionPage::class)
                    ->searchable()
                    ->readonly(),

                Text::make('File Name')
                    ->sortable()
                    ->rules('required', 'max:255')
                    ->help('Name of the asset file'),

                Text::make('File Path')
                    ->rules('required', 'max:500')
                    ->help('Full path to the asset file'),

                Select::make('Asset Type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                        'audio' => 'Audio',
                        'document' => 'Document',
                        'other' => 'Other',
                    ])
                    ->rules('required')
                    ->help('Type of asset'),

                Text::make('MIME Type')
                    ->rules('nullable', 'max:100')
                    ->help('MIME type of the asset'),
            ]),

            Panel::make('File Details', [
                Number::make('File Size')
                    ->rules('nullable', 'integer', 'min:0')
                    ->help('Size of the file in bytes'),

                Number::make('Width')
                    ->rules('nullable', 'integer', 'min:0')
                    ->help('Width in pixels (for images/videos)'),

                Number::make('Height')
                    ->rules('nullable', 'integer', 'min:0')
                    ->help('Height in pixels (for images/videos)'),

                Text::make('Alt Text')
                    ->rules('nullable', 'max:255')
                    ->help('Alternative text for accessibility'),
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
