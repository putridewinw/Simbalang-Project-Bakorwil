<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class PeranMiddleware
{
    public function handle(Request $request, Closure $next, string ...$peran)
    {
        abort_unless($request->user() && in_array($request->user()->peran, $peran, true), 403, 'Anda tidak memiliki hak akses.');
        return $next($request);
    }
}
