<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        $routeMiddleware = $request->route()?->gatherMiddleware() ?? [];
        $isAdminRoute = $request->is('admin/*') || in_array('admin', $routeMiddleware, true);

        return $isAdminRoute ? route('admin.login') : route('portal.login');
    }
}
