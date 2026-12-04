<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Nwidart\Modules\Facades\Module;

class SanitizeInput
{
    public function handle(Request $request, Closure $next)
    {
        if (!in_array(strtolower($request->method()), ['put', 'post'], true)) {
            return $next($request);
        }

        $ignoredFields = config('xss_ignore', ['widget_code']);

        foreach (Module::allEnabled() as $module) {
            $moduleIgnoreFields = config(strtolower($module->getName()) . '::xss_ignore', []);
            $ignoredFields = array_merge($ignoredFields, $moduleIgnoreFields);
        }

        $input = $request->all();
        array_walk_recursive($input, function (&$value, $key) use ($ignoredFields) {
            if (is_string($value) && $value !== '' && !in_array($key, $ignoredFields, true)) {
                $value = preg_replace('#<script(.*?)>(.*?)</script>#is', '', strip_tags($value));
            }
        });

        $request->merge($input);

        return $next($request);
    }
}
