<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        $modules = ['Database', 'PHP'];

        foreach ($modules as $module) {
            $this->loadRoutes($module);
            $this->loadViews($module);
        }
    }

    protected function loadRoutes($module)
    {
        $path = app_path("Modules/{$module}/Routes/web.php");
        if (file_exists($path)) {
            Route::middleware('web')
                ->namespace("App\\Modules\\{$module}\\Controllers")
                ->group($path);
        }
    }

    protected function loadViews($module)
    {
        $path = app_path("Modules/{$module}/Views");
        if (is_dir($path)) {
            $this->loadViewsFrom($path, strtolower($module));
        }
    }
}
