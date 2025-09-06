<?php

namespace App\Nova;

use App\Features\DocTypes\Models\DocType as ModelsDocType;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class DocType extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\DocTypes\Models\DocType>
     */
    public static $model = ModelsDocType::class;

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

            Panel::make('Document Type Information', [
                Text::make('Title')
                    ->sortable()
                    ->rules('required', 'max:255')
                    ->help('Name of the document type'),

                Textarea::make('Description')
                    ->rules('nullable', 'max:1000')
                    ->help('Description of this document type'),
            ]),

            Panel::make('Publications', [
                HasMany::make('Publications')
                    ->collapsable()
                    ->help('Publications of this document type'),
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
