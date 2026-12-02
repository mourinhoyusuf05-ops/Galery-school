<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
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
        View::composer('*', function ($view): void {
            $view->with('site', [
                'name' => Setting::get('school_name', config('gallery.school.name')),
                'tagline' => Setting::get('tagline', config('gallery.school.tagline')),
                'address' => Setting::get('address', config('gallery.school.address')),
                'maps_embed_url' => Setting::get('maps_embed_url', config('gallery.school.maps_embed_url')),
                'maps_link' => Setting::get('maps_link', config('gallery.school.maps_link')),
                'logo' => Setting::logoUrl(),
            ]);
        });
    }
}
