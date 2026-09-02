<?php

namespace App\Providers;

use App\Models\Service;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
      View::composer(['partials.home.navbar'], function ($view) {
    // Get current locale
    // $locale = App::getLocale(); // e.g., 'in' or 'uk'

    // // Map locale to service_area
    // $serviceArea = null;
    // if ($locale === 'in') {
    //     $serviceArea = 'India';
    // } elseif ($locale === 'uk') {
    //     $serviceArea = 'UK';
    // }

    // // Apply dynamic condition
    // $homeMenu = Service::where('service_type', 'home')
    //     ->when($serviceArea, fn($q) => $q->where('service_area', $serviceArea))
    //     ->get();

    // $officeMenu = Service::where('service_type', 'office')
    //     ->when($serviceArea, fn($q) => $q->where('service_area', $serviceArea))
    //     ->get();

    // $view->with(compact('homeMenu', 'officeMenu'));
    
});
    }
}
