<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = null;

        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } elseif (auth()->check() && auth()->user()->locale) {
            $locale = auth()->user()->locale;
            Session::put('locale', $locale);
        }
        
        if ($locale && in_array($locale, ['de_DE', 'en', 'es_ES', 'fr_FR', 'nl_NL', 'pl_PL', 'pt_BR'])) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
