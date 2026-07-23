<?php

namespace App\Http\Middleware;

use App\Constants\Status;
use App\Models\Language;
use Closure;

class LanguageMiddleware
{
    public function handle($request, Closure $next)
    {
        try {
            if (session('lang')) {
                $code = session('lang');
            } else {
                $code = Language::where('is_default', Status::YES)->value('code') ?? 'en';
            }
            app()->setLocale($code);
        } catch (\Throwable $e) {
            app()->setLocale('en');
        }
        return $next($request);
    }
}
