<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocaleFromSession
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', 'fr');
        app()->setLocale($locale);
        return $next($request);
    }
}










