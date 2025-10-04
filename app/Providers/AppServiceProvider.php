<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {


        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\UserRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\UserRepository::class
        );
         $this->app->bind(
            \App\Repositories\Dashboard\Contracts\CompanyRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\CompanyRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\ContractRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\ContractRepository::class
        );

        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\ProfileRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\ProfileRepository::class
        );

        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\SettingRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\SettingRepository::class
        );

        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\RoleRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\RoleRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\AdminRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\AdminRepository::class
        );


        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\CityRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\CityRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\MunicipalityRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\MunicipalityRepository::class
        );
         $this->app->bind(
            \App\Repositories\Dashboard\Contracts\DistrictRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\DistrictRepository::class
        );
                 $this->app->bind(
            \App\Repositories\Dashboard\Contracts\NeighborhoodRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\NeighborhoodRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\DashboardRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\DashboardRepository::class
        );

           $this->app->bind(
             \App\Repositories\Dashboard\Contracts\StatusRepositoryInterface::class,
             \App\Repositories\Dashboard\Eloquent\StatusRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\ContractTypeRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\ContractTypeRepository::class
        );

        $this->app->bind(

            \App\Repositories\Dashboard\Contracts\MissionRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\MissionRepository::class
        );

        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\ArbitrationRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\ArbitrationRepository::class

        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\TransactionRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\TransactionRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\EarningSummaryRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\EarningSummaryRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\TaxTransferRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\TaxTransferRepository::class
        );

        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\NotificationRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\NotificationRepository::class
        );

        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\SectorsRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\SectorsRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\WarehouseRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\WarehouseRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\ContractItemRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\ContractItemRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\UnitRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\UnitRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\LicenseRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\LicenseRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\PriorityRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\PriorityRepository::class
        );
        $this->app->bind(
            \App\Repositories\Dashboard\Contracts\CategoryRepositoryInterface::class,
            \App\Repositories\Dashboard\Eloquent\CategoryRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function ($request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
        View::composer('dashboard.partials.master', function ($view) {
            $unreadNotifications = auth()->user()->unreadNotifications();
            $allNotifications    = auth()->user()->notifications();
            $view->with(['unreadNotifications' => $unreadNotifications, "allNotifications" => $allNotifications]);
        });
        View::composer('dashboard.partials.aside', function ($view) {
            // $winners = Winner::with('user')->limit(7)->get()->pluck('user')->filter(function ($user) {
            //     return !empty($user); // filters out null or empty user objects
            // })->select('id', 'name')->unique();
            // $view->with(['winners' => $winners]);
        });
    }
}
