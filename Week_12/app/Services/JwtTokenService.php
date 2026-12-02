<?php

namespace App\Services;

use App\Models\User;
use JsonException;
use LogicException;

class JwtTokenService
{
    public function issue(User $user): string
    {
        $issuedAt = now()->timestamp;
        $payload = [
            'sub' => (string) $user->getKey(),
            'iat' => $issuedAt,
            'exp' => $issuedAt + ((int) config('jwt.ttl', 60) * 60),
        ];

        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $encodedHeader = $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = hash_hmac('sha256', "{$encodedHeader}.{$encodedPayload}", $this->signingKey(), true);

        return "{$encodedHeader}.{$encodedPayload}.".$this->base64UrlEncode($signature);
    }

    public function validate(string $token): ?int
    {
        $segments = explode('.', $token);
        if (count($segments) !== 3) {
            return null;
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $segments;
        $headerJson = $this->base64UrlDecode($encodedHeader);
        $payloadJson = $this->base64UrlDecode($encodedPayload);
        $signature = $this->base64UrlDecode($encodedSignature);

        if ($headerJson === null || $payloadJson === null || $signature === null) {
            return null;
        }

        try {
            $header = json_decode($headerJson, true, 512, JSON_THROW_ON_ERROR);
            $payload = json_decode($payloadJson, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }

        if (
            ! is_array($header)
            || ! is_array($payload)
            || ($header['alg'] ?? null) !== 'HS256'
        ) {
            return null;
        }

        $signingInput = "{$encodedHeader}.{$encodedPayload}";
        $expectedSignature = hash_hmac('sha256', $signingInput, $this->signingKey(), true);

        if (! hash_equals($expectedSignature, $signature)) {
            return null;
        }

        $userId = $payload['sub'] ?? null;
        $issuedAt = $payload['iat'] ?? null;
        $expiresAt = $payload['exp'] ?? null;
        $now = now()->timestamp;

        if (
            (! is_int($userId) && (! is_string($userId) || ! ctype_digit($userId)))
            || (int) $userId < 1
            || ! is_int($issuedAt)
            || ! is_int($expiresAt)
            || $issuedAt > $now
            || $expiresAt <= $now
            || $expiresAt <= $issuedAt
        ) {
            return null;
        }

        return (int) $userId;
    }

    private function signingKey(): string
    {
        $key = (string) config('jwt.secret', '');

        if (str_starts_with($key, 'base64:')) {
            $decodedKey = base64_decode(substr($key, 7), true);
            if ($decodedKey === false || $decodedKey === '') {
                throw new LogicException('JWT_SECRET or APP_KEY must contain a valid signing key.');
            }

            return $decodedKey;
        }

        if ($key === '') {
            throw new LogicException('Set APP_KEY or JWT_SECRET before using JWT authentication.');
        }

        return $key;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): ?string
    {
        if ($value === '' || ! preg_match('/\A[A-Za-z0-9_-]+\z/', $value)) {
            return null;
        }

        $decoded = base64_decode(strtr($value, '-_', '+/').str_repeat('=', (4 - strlen($value) % 4) % 4), true);

        return $decoded === false ? null : $decoded;
    }
}
