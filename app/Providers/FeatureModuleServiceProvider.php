<?php

namespace App\Providers;

use Composer\Autoload\ClassLoader;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

abstract class FeatureModuleServiceProvider extends ServiceProvider
{
    protected string $moduleName;

    protected bool $loadModuleRoutes = false;

    public function register(): void
    {
        $autoloaders = ClassLoader::getRegisteredLoaders();

        if (!$autoloaders) {
            throw new \RuntimeException('Composer autoloader is not registered.');
        }

        $sourcePath = module_path($this->moduleName, 'app');

        foreach ($autoloaders as $loader) {
            $appPaths = $loader->getPrefixesPsr4()['App\\'] ?? [];

            if (!in_array($sourcePath, $appPaths, true)) {
                $loader->addPsr4('App\\', $sourcePath);
            }
        }

        $this->app->booted(function () use ($sourcePath): void {
            $this->app['view']->addLocation($sourcePath);
            $this->app['view']->addLocation(module_path($this->moduleName, 'Resources/views'));

            if ($this->loadModuleRoutes) {
                $this->app->make('router')->middleware('web')->group(
                    module_path($this->moduleName, 'Routes/web.php')
                );
            }
        });
    }

    /**
     * @param array<class-string, class-string> $listeners
     */
    protected function registerFeatureListeners(array $listeners): void
    {
        foreach ($listeners as $event => $listener) {
            Event::listen($event, $listener);
        }
    }

    /**
     * @param array<class-string, class-string> $observers
     */
    protected function registerFeatureObservers(array $observers): void
    {
        foreach ($observers as $model => $observer) {
            $model::observe($observer);
        }
    }
}
