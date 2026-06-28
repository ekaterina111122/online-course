<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use App\Models\Tariff;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
    View::composer('layouts.app', function ($view) {
        $trialTariff = Tariff::where('duration_type', 'day')->first();
        $monthlyTariff = Tariff::where('duration_type', 'monthly')->first();
        $yearlyTariff = Tariff::where('duration_type', 'yearly')->first();

        $view->with(compact('trialTariff', 'monthlyTariff', 'yearlyTariff'));
    });
        Carbon::setLocale('ru');
    } 
}
