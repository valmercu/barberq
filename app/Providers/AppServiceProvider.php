<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $isLocal = in_array(request()->getHost(), ['127.0.0.1', 'localhost']);
        $isHttpsProxy = request()->header('x-forwarded-proto') === 'https';

        if (!$isLocal || $isHttpsProxy) {
            URL::forceScheme('https');
        }
    }
}