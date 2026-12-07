<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bahasa ditentukan dari alamat: /en/... = English, selain itu Bahasa Indonesia.
 * Admin selalu Bahasa Indonesia karena tidak berada di bawah /en.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1) === 'en' ? 'en' : 'id';

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
