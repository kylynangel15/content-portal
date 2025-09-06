<?php

namespace App\Nova;

use App\Features\Versions\Models\Version as ModelsVersion;
use App\Features\Versions\Services\VersionService;
use App\Nova\Actions\ApproveVersionAction;
use App\Nova\Actions\ArchiveVersionAction;
use App\Nova\Actions\ScheduleVersionAction;
use App\Nova\Actions\SetVersionAsCurrentAction;
use Illuminate\Http\Request;
use Laravel\Nova\Actions\Actionable;
use Laravel\Nova\Fields\Badge;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Markdown;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class Version extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Versions\Models\Version>
     */
    public static $model = ModelsVersion::class;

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
        'version_no',
    ];

    /**
     * The relationships that should be eager loaded on index queries.
     *
     * @var array
     */
    public static $with = ['publication'];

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

            \Laravel\Nova\Fields\Panel::make('Basic Information', [
                BelongsTo::make('Publication')
                    ->hideWhenUpdating()
                    ->searchable(),

                Text::make('Title')
                    ->sortable()
                    ->rules(['required', 'max:255']),

                Text::make('Slug')
                    ->onlyOnDetail(),

                Number::make('Version No.', 'version_no')
                    ->sortable()
                    ->hideWhenUpdating()
                    ->rules(['required', 'numeric']),

                Textarea::make('Description')
                    ->rules(['nullable', 'max:1000']),
            ]),

            \Laravel\Nova\Fields\Panel::make('Version Settings', [
                Select::make('Type')->options([
                    'PDF' => 'PDF',
                    'Docs' => 'Docs',
                    'XML' => 'XML',
                ])
                ->rules(['required']),

                Boolean::make('Approved')
                    ->help('Whether this version has been approved'),

                Boolean::make('Is Current')
                    ->help('Whether this is the current active version'),

                Boolean::make('Archived')
                    ->help('Whether this version has been archived'),

                Boolean::make('Is Supersede')
                    ->help('Whether this version supersedes previous versions'),

                Boolean::make('New Badge')
                    ->help('Whether to show a "new" badge for this version'),

                Boolean::make('Is Parsed')
                    ->help('Whether this version has been parsed'),
            ]),

            \Laravel\Nova\Fields\Panel::make('Scheduling & Dates', [
                DateTime::make('Scheduled At')
                    ->help('When this version is scheduled to be published'),

                DateTime::make('Issue At')
                    ->help('When this version was issued'),

                Date::make('Release Date')
                    ->help('The official release date of this version'),
            ]),

            \Laravel\Nova\Fields\Panel::make('Content', [
                HasMany::make('Renditions')
                    ->collapsable(),

                \Laravel\Nova\Fields\Code::make('Version Meta')
                    ->json()
                    ->onlyOnDetail()
                    ->help('Metadata associated with this version'),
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
        $versionService = new VersionService();

        return [
            (new ApproveVersionAction($versionService))->showInline(),
            (new ArchiveVersionAction($versionService))->showInline(),
            (new ScheduleVersionAction($versionService))->showInline(),
            (new SetVersionAsCurrentAction($versionService))->showInline(),
        ];
    }
}
