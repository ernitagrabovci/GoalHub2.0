<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = 'sq';

        if (auth()->check() && auth()->user()->language) {
            $locale = auth()->user()->language;
        } elseif (session()->has('locale')) {
            $locale = session('locale');
        }

        if (in_array($locale, ['sq', 'en'])) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
