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
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login');
        }

        if (! $user->isApproved()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda belum terverifikasi.',
                    'verification_status' => $user->verification_status->value,
                ], 403);
            }

            return redirect()->route('verifikasi.show')
                ->with('status', 'Akun Anda belum terverifikasi.');
        }

        return $next($request);
    }
}
