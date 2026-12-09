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
            return redirect()->route('login');
        }

        if (! $user->isApproved()) {
            return redirect()->route('verifikasi.show')
                ->with('status', 'Akun Anda belum terverifikasi.');
        }

        return $next($request);
    }
}
