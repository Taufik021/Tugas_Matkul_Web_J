<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithJwt
{
    public function __construct(private JwtTokenService $tokens)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $authorization = trim((string) $request->header('Authorization', ''));

        if ($authorization === '') {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $token = $request->bearerToken();
        $userId = $token === null ? null : $this->tokens->validate($token);
        $user = $userId === null ? null : User::find($userId);

        if (! $user) {
            return response()->json(['message' => 'Token is invalid.'], 401);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
