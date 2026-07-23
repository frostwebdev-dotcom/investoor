<?php

namespace App\Http\Middleware;

use Closure;

class RegistrationStep
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();
        if ($user && !$user->profile_complete) {
            if ($request->is('api/*')) {
                $notify[] = 'Please complete your profile first';
                return response()->json([
                    'remark' => 'profile_incomplete',
                    'status' => 'error',
                    'message' => ['error' => $notify],
                ]);
            }
            return to_route('user.data');
        }
        return $next($request);
    }
}
