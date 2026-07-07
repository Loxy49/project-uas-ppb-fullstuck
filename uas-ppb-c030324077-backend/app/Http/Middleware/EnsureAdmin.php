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
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses ditolak. Khusus Admin.'], 403);
            }

            return redirect()->route('admin.login')->withErrors([
                'email' => 'Akun ini bukan Admin.',
            ]);
        }

        return $next($request);
    }
}
