<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Analysis\RuleRegistry;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            RuleRegistry::class,
            fn (Container $app) => new RuleRegistry($app, config('analysis.handlers', [])),
        );
    }

    public function boot(): void
    {
    }
}
