<?php

namespace App\Providers;

use App\Http\Controllers\RegisterExporterController;
use App\Nova\Comment;
use App\Nova\Dashboards\Main;
use App\Nova\File;
use App\Nova\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use Laravel\Nova\Menu\Menu;
use Laravel\Nova\Menu\MenuItem;
use Laravel\Nova\Menu\MenuSection;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        // add style
        Nova::style('nova-custom', public_path('css/custom.css'));


        Nova::mainMenu(function (Request $request, Menu $menu)
        {
            return array_merge($this->adminSidebar(), $this->dcaSidebar(), $this->exporterSidebar());
        });

        Nova::footer(function (){
            return "";
        });

        if (auth()->user()?->role == 'exporter') {
            $this->exporterSidebar();
        }

        if (auth()->user()?->role == 'admin') {
            $this->adminSidebar();
        }

        if (auth()->user()?->role == 'dca') {
            $this->dcaSidebar();
        }


    }

    /**
     * Register the Nova routes.
     *
     * @return void
     */
    protected function routes()
    {


        Nova::routes()
            ->withAuthenticationRoutes()
            ->withPasswordResetRoutes()
            ->register();

        Route::domain(config('nova.domain'))
            ->middleware(['web'])
            ->group(function ()
            {
                Route::get('/logout', [RegisterExporterController::class, 'logout']);
                Route::get('/register', [RegisterExporterController::class, 'getRegistrationForm']);
                Route::post('/register', [RegisterExporterController::class, 'sendVerificationEmail']);
                Route::get('/registration-code', [RegisterExporterController::class, 'getRegistrationCodePage']);
                Route::post('/registration-code', [RegisterExporterController::class, 'validateRegistrationCode']);
                Route::get('/complete-registration',
                    [RegisterExporterController::class, 'getCompleteRegistrationPage']);
            });

    }

    /**
     * Register the Nova gate.
     *
     * This gate determines who can access Nova in non-local environments.
     *
     * @return void
     */
    protected function gate()
    {
        Gate::define('viewNova', function ($user)
        {
            return true;
        });
    }

    /**
     * Get the dashboards that should be listed in the Nova sidebar.
     *
     * @return array
     */
    protected function dashboards(): array
    {
        return [
            new Main,
        ];
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     *
     * @return array
     */
    public function tools()
    {
        return [];
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    private function dcaSidebar(): array
    {
        if(!auth()->user()->isDca()) {
            return [];
        }
        return [
            MenuSection::make('Role: DCA', [
                MenuItem::dashboard(Main::class),
                MenuItem::resource(File::class),
                MenuItem::resource(Comment::class),
                MenuItem::externalLink('Profile', '/manage/resources/users/'.auth()->user()->id),
                MenuItem::externalLink('Logout', '/logout'),
            ]),
        ];
    }

    private function exporterSidebar(): array
    {
        if(!auth()->user()->isExporter()) {
            return [];
        }

    return [
                MenuSection::make('Role: Exporter', [
                    MenuItem::dashboard(Main::class),
                    MenuItem::resource(File::class),
                    MenuItem::resource(Comment::class),
                    MenuItem::externalLink('Profile', '/manage/resources/users/'.auth()->user()->id),
                    MenuItem::externalLink('Logout', '/logout'),
                ]),
            ];
    }

    private function adminSidebar(): array
    {
        if(!auth()->user()->isAdmin()) {
            return [];
        }

        return [
            MenuSection::make('Role: Admin', [
                MenuItem::dashboard(Main::class),
                MenuItem::resource(User::class),
                MenuItem::resource(File::class),
                MenuItem::resource(Comment::class),
                MenuItem::externalLink('Profile', '/manage/resources/users/'.auth()->user()->id),
                MenuItem::externalLink('Logout', '/logout'),
            ]),
        ];
    }

}
