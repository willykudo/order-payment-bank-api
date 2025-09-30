<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {

        parent::boot();

        $this->routes(function () {
            // Route API default
            // Route::middleware('api')
            //     ->prefix('api')
            //     ->group(base_path('routes/api.php'));

            // Route Web default
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // Tambahkan route v1 custom
            Route::prefix('api/v1')
                ->middleware('api')
                ->group(base_path('routes/v1.php'));
        });
    }
}
