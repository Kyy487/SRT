<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if (! $user->isApproved()) {
            return response()->json([
                'message' => 'Akun Anda belum terverifikasi.',
                'verification_status' => $user->verification_status->value,
            ], 403);
        }

        return $next($request);
    }
}
