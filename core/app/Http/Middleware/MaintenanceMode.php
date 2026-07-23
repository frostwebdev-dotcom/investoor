<?php

namespace App\Http\Middleware;

use Closure;

class MaintenanceMode
{
    public function handle($request, Closure $next)
    {
        if (gs('maintenance_mode')) {
            if ($request->is('api/*')) {
                $notify[] = 'Our application is currently under maintenance mode';
                return response()->json([
                    'remark' => 'maintenance_mode',
                    'status' => 'error',
                    'message' => ['error' => $notify],
                ]);
            }
            abort(503);
        }
        return $next($request);
    }
}
