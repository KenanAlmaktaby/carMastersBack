<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{

    protected function redirectTo($request)
    {
        // For API requests, always return JSON response
        if ($request->is('api/*')) {
            abort(response()->json([
                'message' => 'Unauthenticated.',
                'success' => false
            ], 401));
        }

        // Only attempt redirect for web routes if login route exists
        if (!app('router')->has('login')) {
            abort(401, 'Unauthenticated');
        }

        return route('login');
    }
}
