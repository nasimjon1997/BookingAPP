<?php

namespace App\Providers;

use App\Repositories\BookingRepositoryInterface;
use App\Repositories\EloquentBookingRepository;
use App\Repositories\EloquentServiceRepository;
use App\Repositories\ServiceRepositoryInterface;
use App\Services\BookingService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ServiceRepositoryInterface::class, EloquentServiceRepository::class);
        $this->app->bind(BookingRepositoryInterface::class, EloquentBookingRepository::class);

        // Если нужно, биндим сервис явно (опционально, Laravel авто-разрешит)
        $this->app->bind(BookingService::class, function ($app) {
            return new BookingService(
                $app->make(BookingRepositoryInterface::class),
                $app->make(ServiceRepositoryInterface::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
