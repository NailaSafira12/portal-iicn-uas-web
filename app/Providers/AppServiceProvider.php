<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.*', 'components.*'], function ($view) {
            static $cachedSetting = null;
            static $resolved = false;

            if (! $resolved) {
                $resolved = true;
                try {
                    if (Schema::hasTable('site_settings')) {
                        $cachedSetting = SiteSetting::first();
                    }
                } catch (\Throwable) {
                    $cachedSetting = null;
                }
            }

            $view->with('siteSetting', $cachedSetting);
        });
    }
}
