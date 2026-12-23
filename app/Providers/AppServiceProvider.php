<?php

namespace App\Providers;

use App\Models\MooraCalculation;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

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
        Carbon::setLocale('id');

        Gate::define('manage-procurement', fn (User $user): bool => $user->isStafPengadaan());

        RateLimiter::for('login', function (Request $request): Limit {
            $key = Str::transliterate(Str::lower($request->string('username')->toString())).'|'.$request->ip();

            return Limit::perMinute(10)->by($key);
        });

        View::composer('components.topbar', function (BladeView $view): void {
            $latestCalculation = MooraCalculation::query()
                ->orderByDesc('calculated_at')
                ->orderByDesc('id')
                ->first();

            $view->with([
                'topbarLatestCalculation' => $latestCalculation,
            ]);
        });
    }
}
