<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use PDOException;
use RuntimeException;
use Throwable;

class InstallerController extends Controller
{
    private const REQUIRED_EXTENSIONS = [
        'ctype',
        'curl',
        'fileinfo',
        'gd',
        'intl',
        'mbstring',
        'openssl',
        'pdo',
        'pdo_mysql',
        'tokenizer',
        'xml',
        'zip',
    ];

    private const WRITABLE_PATHS = [
        'storage/app',
        'storage/framework',
        'storage/logs',
        'bootstrap/cache',
    ];

    public function welcome(): View
    {
        return view('installer.welcome');
    }

    public function requirements(): View
    {
        $extensions = collect(self::REQUIRED_EXTENSIONS)
            ->mapWithKeys(fn (string $extension) => [$extension => extension_loaded($extension)]);

        return view('installer.requirements', [
            'phpSupported' => version_compare(PHP_VERSION, '8.1.0', '>='),
            'extensions' => $extensions,
            'requirementsMet' => version_compare(PHP_VERSION, '8.1.0', '>=')
                && $extensions->every(fn (bool $loaded) => $loaded),
        ]);
    }

    public function permissions(): View
    {
        $permissions = collect(self::WRITABLE_PATHS)
            ->mapWithKeys(fn (string $path) => [$path => is_writable(base_path($path))]);

        return view('installer.permissions', [
            'permissions' => $permissions,
            'permissionsMet' => $permissions->every(fn (bool $writable) => $writable),
        ]);
    }

    public function environment(): View
    {
        return view('installer.environment');
    }

    public function saveEnvironment(Request $request): RedirectResponse
    {
        $values = $request->validate([
            'app_url' => ['required', 'url', 'max:255'],
            'host' => ['required', 'string', 'max:255'],
            'port' => ['required', 'integer', 'between:1,65535'],
            'database' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $environment = [
                'APP_URL' => $values['app_url'],
                'DB_CONNECTION' => 'mysql',
                'DB_HOST' => $values['host'],
                'DB_PORT' => (string) $values['port'],
                'DB_DATABASE' => $values['database'],
                'DB_USERNAME' => $values['username'],
                'DB_PASSWORD' => $values['password'] ?? '',
            ];

            $this->writeEnvironment($environment);
            config([
                'database.default' => 'mysql',
                'database.connections.mysql.host' => $environment['DB_HOST'],
                'database.connections.mysql.port' => $environment['DB_PORT'],
                'database.connections.mysql.database' => $environment['DB_DATABASE'],
                'database.connections.mysql.username' => $environment['DB_USERNAME'],
                'database.connections.mysql.password' => $environment['DB_PASSWORD'],
            ]);

            DB::purge('mysql');
            DB::connection('mysql')->getPdo();
        } catch (PDOException $exception) {
            Log::warning('Vertscend installer database connection failed.', ['exception' => $exception]);

            return back()->withInput()->withErrors([
                'database' => 'Could not connect to the database. Check the connection details and try again.',
            ]);
        } catch (RuntimeException $exception) {
            Log::error('Vertscend installer could not save environment settings.', ['exception' => $exception]);

            return back()->withInput()->withErrors([
                'environment' => 'Could not update the .env file. Ensure the application directory is writable.',
            ]);
        }

        return redirect()->route('installer.database');
    }

    public function database(): View
    {
        return view('installer.database');
    }

    public function install(): View|RedirectResponse
    {
        set_time_limit(0);

        $requirementsMet = version_compare(PHP_VERSION, '8.1.0', '>=')
            && collect(self::REQUIRED_EXTENSIONS)->every(fn (string $extension) => extension_loaded($extension));
        $permissionsMet = collect(self::WRITABLE_PATHS)->every(
            fn (string $path) => is_writable(base_path($path))
        );

        if (!$requirementsMet || !$permissionsMet) {
            return redirect()->route(!$requirementsMet ? 'installer.requirements' : 'installer.permissions');
        }

        try {
            DB::connection()->getPdo();

            $migrationStatus = Artisan::call('migrate', ['--force' => true]);
            if ($migrationStatus !== 0) {
                throw new RuntimeException(trim(Artisan::output()) ?: 'Database migrations did not complete.');
            }

            $seedingStatus = Artisan::call('db:seed', ['--force' => true]);
            if ($seedingStatus !== 0) {
                throw new RuntimeException(trim(Artisan::output()) ?: 'Database seeding did not complete.');
            }

            if (file_put_contents(storage_path('installed'), '') === false) {
                throw new RuntimeException('Could not create the installation marker.');
            }
        } catch (Throwable $exception) {
            Log::error('Vertscend installation failed.', ['exception' => $exception]);

            return back()->withErrors([
                'installation' => 'Installation failed. Check the application logs for details.',
            ]);
        }

        return view('installer.complete');
    }

    private function writeEnvironment(array $values): void
    {
        $environmentPath = base_path('.env');

        if (!is_file($environmentPath)) {
            $examplePath = base_path('.env.example');
            if (!is_file($examplePath) || !copy($examplePath, $environmentPath)) {
                throw new RuntimeException('The .env file could not be initialized.');
            }
        }

        $contents = file_get_contents($environmentPath);
        if ($contents === false) {
            throw new RuntimeException('The .env file could not be read.');
        }

        $examplePath = base_path('.env.example');
        $exampleContents = is_file($examplePath) ? file_get_contents($examplePath) : '';
        $exampleKey = $this->environmentValue($exampleContents ?: '', 'APP_KEY');
        $currentKey = $this->environmentValue($contents, 'APP_KEY');

        if ($currentKey === null || $currentKey === '' || $currentKey === $exampleKey) {
            $values['APP_KEY'] = 'base64:' . base64_encode(random_bytes(32));
        }

        foreach ($values as $key => $value) {
            $escapedValue = str_replace(
                ["\\", '"', "\r", "\n"],
                ["\\\\", '\\"', '', ''],
                (string) $value
            );
            $line = $key . '="' . $escapedValue . '"';
            $pattern = '/^' . preg_quote($key, '/') . '=.*/m';

            if (preg_match($pattern, $contents)) {
                $contents = preg_replace_callback(
                    $pattern,
                    fn () => $line,
                    $contents,
                    1
                );
            }
            else {
                $contents .= (str_ends_with($contents, PHP_EOL) ? '' : PHP_EOL) . $line . PHP_EOL;
            }

            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        if (file_put_contents($environmentPath, $contents, LOCK_EX) === false) {
            throw new RuntimeException('The .env file could not be updated.');
        }
    }

    private function environmentValue(string $contents, string $key): ?string
    {
        $pattern = '/^' . preg_quote($key, '/') . '=(.*)$/m';
        if (!preg_match($pattern, $contents, $matches)) {
            return null;
        }

        return trim($matches[1], " \t\n\r\0\x0B\"'");
    }
}
