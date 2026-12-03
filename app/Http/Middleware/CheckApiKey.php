<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $providedKey = $request->header('X-API-Key');
        $validKey = config('services.api_key');

        if (!$providedKey || !$validKey || !hash_equals($validKey, $providedKey)) {
            return response()->json([
                'message' => 'No autorizado. API Key inválida o ausente.',
            ], 401);
        }
        return $next($request);
    }
}
