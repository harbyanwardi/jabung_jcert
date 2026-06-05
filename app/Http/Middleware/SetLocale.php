<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');
        
        if (in_array($locale, ['id', 'en', 'ja'])) {
            App::setLocale($locale);
        } else {
            App::setLocale('id'); // fallback
        }

        // Share the current locale with all views
        view()->share('current_locale', App::getLocale());

        return $next($request);
    }
}
