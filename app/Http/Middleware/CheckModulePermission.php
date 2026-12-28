<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModulePermission
{
    public function handle(Request $request, Closure $next, string ...$parameters): Response
    {
        $user = $request->user();
        $action = 'read';
        $moduleKeys = $parameters;
        $lastParameter = end($parameters);

        if (in_array($lastParameter, ['read', 'edit', 'delete'], true)) {
            $action = $lastParameter;
            array_pop($moduleKeys);
        }

        abort_unless(
            $user && collect($moduleKeys)->contains(fn (string $key): bool => $user->hasPermission($key, $action)),
            403,
            'You do not have access to this module.'
        );

        return $next($request);
    }
}
