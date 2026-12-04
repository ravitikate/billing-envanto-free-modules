<?php

namespace Modules\Contracts\Providers;

use Illuminate\Support\Facades\Blade;
use App\Providers\FeatureModuleServiceProvider;

class ContractsServiceProvider extends FeatureModuleServiceProvider
{
    protected string $moduleName = 'Contracts';

    protected string $moduleNameLower = 'contracts';

    protected bool $loadModuleRoutes = true;

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
        $this->registerFeatureListeners([
            \App\Events\ContractSignedEvent::class => \App\Listeners\ContractSignedListener::class,
            \App\Events\NewContractEvent::class => \App\Listeners\NewContractListener::class,
        ]);
        $this->registerFeatureObservers([
            \App\Models\Contract::class => \App\Observers\ContractObserver::class,
            \App\Models\ContractDiscussion::class => \App\Observers\ContractDiscussionObserver::class,
            \App\Models\ContractFile::class => \App\Observers\ContractFileObserver::class,
            \App\Models\ContractRenew::class => \App\Observers\ContractRenewObserver::class,
            \App\Models\ContractSign::class => \App\Observers\ContractSignObserver::class,
            \App\Models\ContractTemplate::class => \App\Observers\ContractTemplateObserver::class,
            \App\Models\ContractType::class => \App\Observers\ContractTypeObserver::class,
        ]);
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        parent::register();
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        // $this->commands([]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'Resources/lang'), $this->moduleNameLower);
            $this->loadJsonTranslationsFrom(module_path($this->moduleName, 'Resources/lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $this->publishes([module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower.'.php')], 'config');
        $this->mergeConfigFrom(module_path($this->moduleName, 'Config/config.php'), $this->moduleNameLower);
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->moduleNameLower);
        $sourcePath = module_path($this->moduleName, 'Resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->moduleNameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);

        $componentNamespace = str_replace('/', '\\', config('modules.namespace').'\\'.$this->moduleName.'\\'.config('modules.paths.generator.component-class.path'));
        Blade::componentNamespace($componentNamespace, $this->moduleNameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->moduleNameLower)) {
                $paths[] = $path.'/modules/'.$this->moduleNameLower;
            }
        }

        return $paths;
    }
}
