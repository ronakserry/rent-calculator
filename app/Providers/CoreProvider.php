<?php

namespace App\Providers;

use App\Core\Core;
use App\Core\CommandParser;
use App\Core\CommandRouter;
use App\Core\PluginManager;
use App\Core\PluginRegistry;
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

    public function boot(PluginManager $plugins): void
    {
        $plugins->syncRegistry();
    }
}
