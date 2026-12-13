<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-API-KEY', $request->query('api_key'));

        $apiKey = ApiKey::where('key', $key)->first();

        if (! $apiKey) {
            abort(401, 'Invalid API key');
        }

        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}
