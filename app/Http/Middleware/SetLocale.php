<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    /**
     * Set locale from session (default: ar).
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', 'ar');

        if (!in_array($locale, ['ar', 'en'], true)) {
            $locale = 'ar';
        }

        App::setLocale($locale);

        return $next($request);
    }
}

