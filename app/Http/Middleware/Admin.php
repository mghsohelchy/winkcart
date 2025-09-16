<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Only allow users with type = 1
        if (!$user || (int)($user->type ?? 0) !== 1) {
            return redirect()->route('home')
                ->with('error', 'Access denied. Admins only.');
        }

        return $next($request);
    }
}
