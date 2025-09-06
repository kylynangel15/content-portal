<?php

namespace App\Nova;

use App\Features\AccessRequests\Models\AccessRequest as ModelsAccessRequest;
use App\Features\AccessRequests\Enums\AccessRequestStatusEnum;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class AccessRequest extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\AccessRequests\Models\AccessRequest>
     */
    public static $model = ModelsAccessRequest::class;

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
        'organization_name',
        'reason',
    ];

    /**
     * The relationships that should be eager loaded on index queries.
     *
     * @var array
     */
    public static $with = ['user'];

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

            Panel::make('Request Information', [
                BelongsTo::make('User')
                    ->searchable()
                    ->readonly(),

                Text::make('Organization Name')
                    ->sortable()
                    ->rules('required', 'max:255')
                    ->help('Name of the organization requesting access'),

                Textarea::make('Reason')
                    ->rules('required', 'max:1000')
                    ->help('Reason for requesting access'),

                Select::make('Status')
                    ->options([
                        AccessRequestStatusEnum::PENDING->value => 'Pending',
                        AccessRequestStatusEnum::APPROVED->value => 'Approved',
                        AccessRequestStatusEnum::REJECTED->value => 'Rejected',
                    ])
                    ->rules('required')
                    ->default(AccessRequestStatusEnum::PENDING->value),
            ]),

            Panel::make('Decision Information', [
                Textarea::make('Decision Reason')
                    ->rules('nullable', 'max:1000')
                    ->help('Reason for approval or rejection'),

                DateTime::make('Decision Made At')
                    ->onlyOnDetail()
                    ->help('When the decision was made'),

                Text::make('Decision Made By')
                    ->onlyOnDetail()
                    ->help('Who made the decision'),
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
