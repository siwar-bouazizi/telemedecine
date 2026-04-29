<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->segment(1);

        if (!in_array($locale, ['fr', 'en'])) {
            $locale = session('locale', 'fr');
        }

        App::setLocale($locale);
        session(['locale' => $locale]);

        return $next($request);
    }
}