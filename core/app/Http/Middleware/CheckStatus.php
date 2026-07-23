<?php

namespace App\Http\Middleware;

use App\Constants\Status;
use Closure;

class CheckStatus
{
    public function handle($request, Closure $next)
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->status == Status::USER_ACTIVE) {
                if ($request->is('api/*')) {
                    if ($user->kv == Status::KYC_UNVERIFIED) {
                        // allow; KYC handled separately
                    }
                }
                return $next($request);
            }
            if ($request->is('api/*')) {
                $notify[] = 'Your account has been banned';
                return response()->json([
                    'remark' => 'ban_user',
                    'status' => 'error',
                    'message' => ['error' => $notify],
                ]);
            }
            return to_route('user.banned');
        }
        return $next($request);
    }
}
