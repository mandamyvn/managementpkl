<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User; 

class SiswaMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
{
    if (auth()->check()) {
        \Log::info('Role login: ' . auth()->user()->role);
    }

    if (auth()->check() && auth()->user()->role === 'siswa') {
        \Log::info('SiswaMiddleware passed');
        return $next($request);
    }

    \Log::warning('SiswaMiddleware blocked user');
    return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini');
}
}