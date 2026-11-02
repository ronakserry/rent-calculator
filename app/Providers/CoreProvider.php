<?php

namespace App\Providers;

use App\Core\Core;
use App\Core\CommandParser;
use App\Core\CommandRouter;
use App\Core\PluginManager;
use App\Core\PluginRegistry;
use App\Plugins\Calculator\RentalCalculatorPlugin;
use Illuminate\Support\ServiceProvider;

class CoreProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PluginRegistry::class);

        $this->app->singleton(PluginManager::class);

        $this->app->singleton(CommandParser::class);

        $this->app->singleton(CommandRouter::class);

        $this->app->singleton(Core::class);
    }

    public function boot(): void
    {
        $pluginManager = $this->app->make(PluginManager::class);

        $pluginManager->register(
            $this->app->make(RentalCalculatorPlugin::class)
        );
    }
}
