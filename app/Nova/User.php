<?php

namespace App\Nova;

use App\Features\Users\Models\User as ModelsUser;
use App\Features\Users\Enums\UserStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\BelongsToMany;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Gravatar;
use Laravel\Nova\Fields\HasOne;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Panel;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Http\Requests\NovaRequest;

class User extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Features\Users\Models\User>
     */
    public static $model = ModelsUser::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'full_name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id', 'first_name', 'last_name', 'email', 'company', 'position',
    ];

    /**
     * The relationships that should be eager loaded on index queries.
     *
     * @var array
     */
    public static $with = ['department', 'roles'];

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

            Panel::make('Basic Information', [
                Gravatar::make()->maxWidth(50),

                Text::make('First Name')
                    ->sortable()
                    ->rules('required', 'max:255'),

                Text::make('Last Name')
                    ->sortable()
                    ->rules('required', 'max:255'),

                Text::make('Full Name')
                    ->onlyOnDetail()
                    ->resolveUsing(function ($value, $resource) {
                        return $resource->full_name;
                    }),

                Text::make('Email')
                    ->sortable()
                    ->rules('required', 'email', 'max:254')
                    ->creationRules('unique:users,email')
                    ->updateRules('unique:users,email,{{resourceId}}'),

                Password::make('Password')
                    ->onlyOnForms()
                    ->creationRules('required', Rules\Password::defaults())
                    ->updateRules('nullable', Rules\Password::defaults()),
            ]),

            Panel::make('Professional Information', [
                Text::make('Phone Number')
                    ->rules('nullable', 'max:255'),

                Text::make('Company')
                    ->rules('nullable', 'max:255'),

                Text::make('Position')
                    ->rules('nullable', 'max:255'),

                Text::make('Affiliation')
                    ->rules('nullable', 'max:255'),

                BelongsTo::make('Department')
                    ->nullable()
                    ->searchable(),
            ]),

            Panel::make('Account Status', [
                Select::make('Status')
                    ->options([
                        UserStatus::PENDING->value => 'Pending',
                        UserStatus::APPROVED->value => 'Approved',
                        UserStatus::REJECTED->value => 'Rejected',
                        UserStatus::SUSPENDED->value => 'Suspended',
                    ])
                    ->rules('required'),

                Boolean::make('Is Active')
                    ->rules('boolean'),

                Boolean::make('Download Permission')
                    ->rules('boolean'),

                DateTime::make('Last Login At')
                    ->onlyOnDetail(),
            ]),

            Panel::make('Account Setup', [
                Text::make('Account Setup Token')
                    ->onlyOnDetail()
                    ->canSee(function ($request) {
                        return $request->user()->isAnIntelsatAdmin();
                    }),

                DateTime::make('Account Setup Token Expires At')
                    ->onlyOnDetail()
                    ->canSee(function ($request) {
                        return $request->user()->isAnIntelsatAdmin();
                    }),
            ]),

            Panel::make('Relationships', [
                BelongsToMany::make('Organizations')
                    ->fields(function () {
                        return [
                            Boolean::make('Is Admin'),
                        ];
                    })
                    ->searchable()
                    ->collapsable(),

                BelongsToMany::make('Collections')
                    ->searchable()
                    ->collapsable(),

                \Laravel\Nova\Fields\MorphToMany::make('Roles', 'roles', \Sereny\NovaPermissions\Nova\Role::class),
                \Laravel\Nova\Fields\MorphToMany::make('Permissions', 'permissions', \Sereny\NovaPermissions\Nova\Permission::class),

                HasOne::make('Access Request', 'accessRequest', AccessRequest::class)
                    ->nullable(),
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
