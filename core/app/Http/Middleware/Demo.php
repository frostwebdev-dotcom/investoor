<?php

namespace App\Http\Middleware;

use Closure;

class Demo
{
    public function handle($request, Closure $next)
    {
        if (gs('system_customized')) {
            // continue
        }
        if (config('app.demo') || env('DEMO_MODE')) {
            if ($request->isMethod('post') || $request->isMethod('put') || $request->isMethod('delete') || $request->isMethod('patch')) {
                $notify[] = ['warning', 'You cannot change anything in demo mode'];
                if ($request->ajax() || $request->is('api/*')) {
                    return response()->json(['remark' => 'demo', 'status' => 'error', 'message' => ['error' => ['Demo mode enabled']]]);
                }
                return back()->withNotify($notify);
            }
        }
        return $next($request);
    }
}
