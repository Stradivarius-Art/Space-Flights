<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\AuthInterface;
use App\Contracts\LunarMissionInterface;
use App\Contracts\BookingFlightInterface;
use App\Contracts\SearchInterface;
use App\Services\Auth\AuthService;
use App\Services\LunarMissions\LunarMissionService;
use App\Services\SpaceFlights\BookingFlightService;
use App\Action\SearchAction;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
       $this->app->bind(AuthInterface::class, AuthService::class);
       $this->app->bind(LunarMissionInterface::class, LunarMissionService::class);
       $this->app->bind(BookingFlightInterface::class, BookingFlightService::class);
       $this->app->bind(SearchInterface::class, SearchAction::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
