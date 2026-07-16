<?php

namespace Moe\Foundation\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', $request->cookie('locale', config('moe-foundation.locale.default')));

        if (!in_array($locale, config('moe-foundation.locale.supported', ['id', 'en']), true)) {
            $locale = config('moe-foundation.locale.default');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
