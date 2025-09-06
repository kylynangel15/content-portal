<?php

namespace App\Nova;

use App\Features\Watermarks\Models\Watermark as ModelsWatermark;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Color;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\MorphToMany;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class Watermark extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Watermarks\Models\Watermark>
     */
    public static $model = ModelsWatermark::class;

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
        'text',
    ];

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
                Text::make('Name')
                    ->sortable()
                    ->rules('required', 'max:255')
                    ->help('Display name for this watermark'),

                Text::make('Text')
                    ->sortable()
                    ->rules('required', 'max:255')
                    ->help('The text that will appear as watermark'),

                Textarea::make('Description')
                    ->rules('nullable', 'max:500')
                    ->help('Optional description of this watermark'),
            ]),

            Panel::make('Appearance Settings', [
                Color::make('Color')
                    ->rules('required')
                    ->help('Color of the watermark text'),

                Number::make('Font Size')
                    ->rules('required', 'integer', 'min:8', 'max:200')
                    ->default(130)
                    ->help('Font size for the watermark text'),

                Number::make('Opacity')
                    ->rules('required', 'numeric', 'min:0', 'max:1')
                    ->step(0.1)
                    ->default(0.5)
                    ->help('Opacity level (0.0 to 1.0)'),

                Select::make('Position')
                    ->options([
                        'center' => 'Center',
                        'top-left' => 'Top Left',
                        'top-right' => 'Top Right',
                        'bottom-left' => 'Bottom Left',
                        'bottom-right' => 'Bottom Right',
                        'top-center' => 'Top Center',
                        'bottom-center' => 'Bottom Center',
                    ])
                    ->rules('required')
                    ->default('center')
                    ->help('Position of the watermark on the page'),

                Number::make('Rotation')
                    ->rules('nullable', 'integer', 'min:-360', 'max:360')
                    ->default(0)
                    ->help('Rotation angle in degrees'),
            ]),

            Panel::make('Layout Settings', [
                Number::make('X Offset')
                    ->rules('nullable', 'integer')
                    ->default(0)
                    ->help('Horizontal offset from position'),

                Number::make('Y Offset')
                    ->rules('nullable', 'integer')
                    ->default(0)
                    ->help('Vertical offset from position'),

                Boolean::make('Repeat')
                    ->help('Whether to repeat the watermark across the page'),

                Number::make('Spacing X')
                    ->rules('nullable', 'integer', 'min:0')
                    ->help('Horizontal spacing between repeated watermarks'),

                Number::make('Spacing Y')
                    ->rules('nullable', 'integer', 'min:0')
                    ->help('Vertical spacing between repeated watermarks'),
            ]),

            Panel::make('Status', [
                Boolean::make('Is Active')
                    ->help('Whether this watermark is active and can be used'),

                Boolean::make('Is Default')
                    ->help('Whether this is the default watermark'),
            ]),

            Panel::make('Usage', [
                MorphToMany::make('Publications')
                    ->searchable()
                    ->collapsable()
                    ->help('Publications using this watermark'),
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
