<?php

declare(strict_types=1);

namespace App\Providers;

use AIArmada\Events\Features\Catalog\Models\Event;
use AIArmada\Events\Features\Catalog\Models\EventOccurrence;
use App\Models\TrainingEvent;
use App\Models\User;
use App\Observers\EventObserver;
use App\Observers\OccurrenceObserver;
use App\Policies\TrainingEventPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        Gate::before(function (?User $user, string $ability): ?bool {
            return $user?->isAdmin() === true ? true : null;
        });
        Gate::policy(TrainingEvent::class, TrainingEventPolicy::class);

        RateLimiter::for('checkout', fn (Request $request): Limit => Limit::perMinute(10)->by($request->ip()));
        RateLimiter::for('confirmation', fn (Request $request): Limit => Limit::perMinute(30)->by($request->ip()));
        RateLimiter::for('media', fn (Request $request): Limit => Limit::perMinute(120)->by($request->ip()));
        RateLimiter::for('team-enquiry', fn (Request $request): Limit => Limit::perMinutes(10, 5)->by($request->ip()));

        Event::observe(EventObserver::class);
        EventOccurrence::observe(OccurrenceObserver::class);
    }
}
