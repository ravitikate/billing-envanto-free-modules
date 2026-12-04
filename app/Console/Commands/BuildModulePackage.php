<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class BuildModulePackage extends Command
{
    protected $signature = 'modules:package
        {modules* : Module names to include}
        {--output= : ZIP destination relative to the application root}';

    protected $description = 'Build a ZIP containing the selected modules and their declared dependencies';

    public function handle(): int
    {
        if (!class_exists(ZipArchive::class)) {
            $this->error('The PHP ZIP extension is required to build module packages.');

            return self::FAILURE;
        }

        $selectedModules = $this->resolveModuleNames($this->argument('modules'));

        if ($selectedModules === null) {
            return self::FAILURE;
        }

        $includedModules = $this->resolveDependencies($selectedModules);

        if ($includedModules === null) {
            return self::FAILURE;
        }

        $output = $this->option('output');

        $outputSegments = $output === null ? [] : preg_split('/[\\\\\\/]+/', $output);

        if ($output !== null && ($output === '' || Str::startsWith($output, ['/', '\\']) || preg_match('/^[A-Za-z]:[\\\\\\/]/', $output) || in_array('..', $outputSegments, true))) {
            $this->error('The output path must be a relative path inside the application root.');

            return self::FAILURE;
        }

        $output ??= 'storage/app/module-packages/modules-' . Str::slug(implode('-', $includedModules)) . '.zip';
        $destination = base_path($output);
        File::ensureDirectoryExists(dirname($destination));

        $archive = new ZipArchive();
        $openResult = $archive->open($destination, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        if ($openResult !== true) {
            $this->error("Unable to create module package at {$destination}.");

            return self::FAILURE;
        }

        $packageCreated = true;
        $archiveClosed = false;

        try {
            foreach ($includedModules as $moduleName) {
                $modulePath = base_path('Modules/' . $moduleName);
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($modulePath, RecursiveDirectoryIterator::SKIP_DOTS)
                );

                foreach ($files as $file) {
                    if (!$file->isFile() || $file->isLink()) {
                        continue;
                    }

                    $relativePath = substr($file->getPathname(), strlen($modulePath) + 1);
                    $archivePath = 'Modules/' . $moduleName . '/' . str_replace('\\', '/', $relativePath);

                    if (!$archive->addFile($file->getPathname(), $archivePath)) {
                        $this->error("Unable to add {$archivePath} to the module package.");
                        $packageCreated = false;
                        break 2;
                    }
                }
            }

            if ($packageCreated) {
                $manifest = [
                    'selectedModules' => $selectedModules,
                    'includedModules' => $includedModules,
                ];

                $manifestJson = json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

                if ($manifestJson === false || !$archive->addFromString('module-package.json', $manifestJson)) {
                    $this->error('Unable to write the package manifest.');
                    $packageCreated = false;
                }
            }
        } finally {
            $archiveClosed = $archive->close();
        }

        if (!$archiveClosed) {
            $this->error('Unable to finalize the module package archive.');
        }

        if (!$packageCreated || !$archiveClosed) {
            File::delete($destination);

            return self::FAILURE;
        }

        $this->info('Module package created: ' . $destination);
        $this->line('Included modules: ' . implode(', ', $includedModules));
        $this->comment('Extract this archive at the application root; it contains module code, not the shared application core.');

        return self::SUCCESS;
    }

    /**
     * @param array<int, string> $requestedModules
     * @return array<int, string>|null
     */
    private function resolveModuleNames(array $requestedModules): ?array
    {
        $availableModules = [];

        foreach (File::directories(base_path('Modules')) as $directory) {
            $moduleName = basename($directory);

            if (is_file($directory . DIRECTORY_SEPARATOR . 'module.json')) {
                $availableModules[strtolower($moduleName)] = $moduleName;
            }
        }

        $resolvedModules = [];

        foreach ($requestedModules as $requestedModule) {
            $moduleName = $availableModules[strtolower($requestedModule)] ?? null;

            if ($moduleName === null) {
                $this->error("Unknown module: {$requestedModule}");

                return null;
            }

            if (!in_array($moduleName, $resolvedModules, true)) {
                $resolvedModules[] = $moduleName;
            }
        }

        return $resolvedModules;
    }

    /**
     * @param array<int, string> $selectedModules
     * @return array<int, string>|null
     */
    private function resolveDependencies(array $selectedModules): ?array
    {
        $includedModules = [];
        $pendingModules = $selectedModules;

        while ($pendingModules !== []) {
            $moduleName = array_shift($pendingModules);

            if (in_array($moduleName, $includedModules, true)) {
                continue;
            }

            $configPath = base_path('Modules/' . $moduleName . '/module.json');
            $config = json_decode(File::get($configPath), true);

            if (!is_array($config)) {
                $this->error("Invalid module metadata: {$configPath}");

                return null;
            }

            $requirements = $config['requires'] ?? [];

            if (!is_array($requirements)) {
                $this->error("Invalid requirements in module metadata: {$configPath}");

                return null;
            }

            $includedModules[] = $moduleName;

            foreach ($requirements as $requirement) {
                if (!is_string($requirement)) {
                    $this->error("Invalid dependency in module metadata: {$configPath}");

                    return null;
                }

                $resolved = $this->resolveModuleNames([$requirement]);

                if ($resolved === null) {
                    $this->error("Module {$moduleName} declares a missing dependency: {$requirement}");

                    return null;
                }

                if (!in_array($resolved[0], $includedModules, true) && !in_array($resolved[0], $pendingModules, true)) {
                    $pendingModules[] = $resolved[0];
                }
            }
        }

        return $includedModules;
    }
}
