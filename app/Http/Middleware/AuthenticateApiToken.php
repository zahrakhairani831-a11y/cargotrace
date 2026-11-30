<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $plainTextToken = $request->bearerToken();
        abort_unless($plainTextToken, 401, 'Token Bearer diperlukan.');

        $apiToken = ApiToken::with('user')->where('token_hash', hash('sha256', $plainTextToken))->first();
        abort_unless($apiToken && (! $apiToken->expires_at || $apiToken->expires_at->isFuture()), 401, 'Token tidak valid atau kedaluwarsa.');

        $apiToken->forceFill(['last_used_at' => now()])->save();
        $request->setUserResolver(fn () => $apiToken->user);
        $request->attributes->set('api_token', $apiToken);

        return $next($request);
    }
}
