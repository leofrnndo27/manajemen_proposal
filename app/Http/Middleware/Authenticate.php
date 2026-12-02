<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(\Illuminate\Http\Request $request): ?string
    {
        // Jika requestnya adalah untuk area admin, arahkan ke login admin.
        // Jika tidak, arahkan ke login biasa.
        if ($request->is('admin') || $request->is('admin/*')) {
            return $request->expectsJson() ? null : route('admin.login');
        }

        return $request->expectsJson() ? null : route('login');
    }
}
