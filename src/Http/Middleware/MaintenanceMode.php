<?php

namespace Moe\Foundation\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (App::isDownForMaintenance()) {
            throw new HttpException(503);
        }

        $maintenance = \Setting::get('maintenance_mode', false);

        if ($maintenance) {
            $message = \Setting::get('maintenance_message', 'We are currently under maintenance.');
            return response()->view('errors.503', ['message' => $message], 503);
        }

        return $next($request);
    }
}
