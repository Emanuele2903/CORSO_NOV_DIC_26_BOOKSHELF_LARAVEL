<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockNight
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ora= now()->hour;
        if ($ora >= 14 && $ora < 18) {
            abort(403, 'A quest\'ora non si inseriscono libri.');
        }
        return $next($request);
    }
}
