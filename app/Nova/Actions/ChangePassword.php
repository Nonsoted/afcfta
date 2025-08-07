<?php

namespace App\Nova\Actions;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Password;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;
use Lexicon\ActionButtonSelector\ActionAsButton;

class ChangePassword extends Action
{
    use InteractsWithQueue, Queueable, ActionAsButton;

    /**
     * Perform the action on the given models.
     *
     * @param  \Laravel\Nova\Fields\ActionFields  $fields
     * @param  \Illuminate\Support\Collection  $models
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $user = $models->first();

        if($fields->new_password && $fields->confirm_password && $fields->new_password != $fields->confirm_password) {
            return Action::danger('Passwords do not match!');
        }

        if(password_verify($fields->current_password, $user->password)) {
            $user->password = bcrypt($fields->new_password);
            $user->save();

            return Action::message('Password changed!');
        }
    }

    /**
     * Get the fields available on the action.
     *
     * @param  \Laravel\Nova\Http\Requests\NovaRequest  $request
     * @return array
     */
    public function fields(NovaRequest $request)
    {
        return [
            Password::make('Current Password'),
            Password::make('New Password'),
            Password::make('Confirm Password'),
        ];
    }
}
