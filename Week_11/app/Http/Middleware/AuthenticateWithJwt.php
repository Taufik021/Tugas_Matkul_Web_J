<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use DomainException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use UnexpectedValueException;

class AuthenticateWithJwt
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        try {
            $claims = JWT::decode($token, new Key($this->signingKey(), 'HS256'));
        } catch (InvalidArgumentException|DomainException|UnexpectedValueException) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (
            ! isset($claims->iss, $claims->sub)
            || $claims->iss !== config('app.url')
            || ! is_string($claims->sub)
            || $claims->sub === ''
        ) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $user = User::find($claims->sub);

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->setUserResolver(fn () => $user);

        return $next($request);
    }

    private function signingKey(): string
    {
        $key = config('app.key');

        if (! is_string($key) || $key === '') {
            throw new RuntimeException('The application key must be configured to verify JWTs.');
        }

        if (str_starts_with($key, 'base64:')) {
            $decodedKey = base64_decode(substr($key, 7), true);

            if ($decodedKey === false || $decodedKey === '') {
                throw new RuntimeException('The application key is not valid base64.');
            }

            return $decodedKey;
        }

        return $key;
    }
}
