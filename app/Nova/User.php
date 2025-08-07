<?php

namespace App\Nova;

use App\Nova\Actions\ChangePassword;
use App\Nova\Filters\UserFilter;
use App\Nova\Metrics\RegisteredAdmins;
use App\Nova\Metrics\RegisteredDCAs;
use App\Nova\Metrics\RegisteredExporters;
use Laravel\Nova\Fields\Code;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Email;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Textarea;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Laravel\Nova\Fields\Gravatar;
use Laravel\Nova\Http\Requests\NovaRequest;

class User extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var class-string<\App\Models\User>
     */
    public static $model = \App\Models\User::class;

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
        'id', 'name', 'email', 'company_name','rc_number','phone',
    ];


    public function fields(Request $request)
    {
        return [
            ID::make()->sortable(),

            Text::make('Name')
                ->sortable()
                ->rules('required', 'max:255'),

            Email::make('Email')
                ->sortable()
                ->rules('required', 'email', 'max:255')
                ->creationRules('unique:users,email')
                ->updateRules('unique:users,email,{{resourceId}}'),

            DateTime::make('Email Verified At')
                ->exceptOnForms()
                ->hideFromIndex()
                ->nullable(),

            Select::make('Role')

                ->hideWhenCreating(function ($request) {
                    return $request->user()->role != 'admin';
                })
                ->hideWhenUpdating(function ($request) {
                    return $request->user()->role != 'admin';
                })
                ->options([
                    'dca' => 'DCA',
                    'exporter' => 'Exporter',
                    'admin' => 'Admin',
                ])
                ->displayUsingLabels()
                ->sortable()
                ->rules('required'),

            // For JSON fields, you might use Textarea and handle the encoding/decoding
//            Code::make('Metadata')
//                ->nullable()
//                ->displayUsing(function ($value) {
//                    return json_encode($value);
//                })->exceptOnForms(),

            Text::make('Company Name')->nullable(),
            Text::make('Designation')->nullable(),
            Text::make('RC Number', 'rc_number')->nullable(),
            Text::make('State')->nullable(),
            Text::make('LGA')->nullable()->hideFromIndex(),
            Textarea::make('Address')->nullable(),
            Text::make('Phone')->nullable(),

            Password::make('Password')
                ->onlyOnForms()
                ->hideWhenUpdating(function ($request) {
                    return $request->user()->role != 'admin';
                })
                ->creationRules('required', 'string', 'min:8')
                ->updateRules('nullable', 'string', 'min:8'),

            DateTime::make('Created At')->exceptOnForms(),
            DateTime::make('Updated At')->exceptOnForms()

        ];
    }


    public function cards(NovaRequest $request)
    {
        return [
            RegisteredAdmins::make()->canSee(function (){
                return auth()->user()->isAdmin();
            }),
            RegisteredDCAs::make()->canSee(function (){
                return auth()->user()->isAdmin();
            }),
            RegisteredExporters::make()->canSee(function (){
                return auth()->user()->isAdmin();
            }),
        ];
    }

    public function filters(NovaRequest $request)
    {
        return [
            UserFilter::make()->canSee(function (){
                return auth()->user()->isAdmin();
            })
        ];
    }

    public function lenses(NovaRequest $request)
    {
        return [];
    }

    public function actions(NovaRequest $request)
    {
        return [
            ChangePassword::make()->confirmButtonText("Change")
        ];
    }
}
