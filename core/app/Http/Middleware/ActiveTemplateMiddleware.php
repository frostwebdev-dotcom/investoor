<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ActiveTemplateMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $templateName = activeTemplateName();
        $templatePath = resource_path('views/templates/' . $templateName);
        view()->addNamespace('Template', $templatePath);

        $viewShare['activeTemplate'] = activeTemplate();
        $viewShare['activeTemplateTrue'] = activeTemplate(true);
        view()->share($viewShare);

        view()->composer(['Template::partials.seo', 'partials.seo'], function ($view) {
            $seo = \App\Models\Frontend::where('data_keys', 'seo.data')->first();
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });

        return $next($request);
    }
}
