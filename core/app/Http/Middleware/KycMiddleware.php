<?php

namespace App\Http\Middleware;

use App\Constants\Status;
use Closure;

class KycMiddleware
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();
        if ($user && $user->kv == Status::KYC_UNVERIFIED) {
            $notify[] = ['error', 'You are not KYC verified. Please verify first'];
            if ($request->is('api/*')) {
                return response()->json([
                    'remark' => 'kyc_unverified',
                    'status' => 'error',
                    'message' => ['error' => ['You are not KYC verified']],
                ]);
            }
            return to_route('user.kyc.form')->withNotify($notify);
        }
        if ($user && $user->kv == Status::KYC_PENDING) {
            $notify[] = ['warning', 'Your KYC is pending approval'];
            if ($request->is('api/*')) {
                return response()->json([
                    'remark' => 'kyc_pending',
                    'status' => 'error',
                    'message' => ['error' => ['Your KYC is pending']],
                ]);
            }
            return to_route('user.home')->withNotify($notify);
        }
        return $next($request);
    }
}
