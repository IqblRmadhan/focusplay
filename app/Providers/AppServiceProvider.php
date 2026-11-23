<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\JWT\IdTokenVerifier;
use Symfony\Component\Cache\Adapter\Psr16Adapter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(IdTokenVerifier::class, function ($app) {
            $project = $app['config']->get('firebase.default');
            $cache = $app['cache']->store($app['config']->get("firebase.projects.{$project}.cache_store", 'file'));

            return IdTokenVerifier::createWithProjectIdAndCache(
                $app['config']->get('firebase.web.projectId'),
                new Psr16Adapter($cache),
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
