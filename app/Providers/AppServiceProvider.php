<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();

        view()->composer(['dashboard', 'dashboard.*', 'components.dashboard-sidebar'], function ($view) {
            if (auth()->check() && auth()->user()->team) {
                $user = auth()->user();
                $team = $user->team;
                $pendingLeave = \App\Models\LeaveRequest::where('status', 'pending')->whereHas('user', function($q) use ($user) {
                    $q->where('team_id', $user->team_id);
                })->count();

                $view->with([
                    'team' => $team,
                    'pendingLeave' => $pendingLeave
                ]);
            }
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
