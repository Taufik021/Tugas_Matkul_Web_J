<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Hanya admin yang dapat melakukan aksi ini.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Halaman ini khusus untuk admin.');
        }

        return $next($request);
    }
}
