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

        // Checked on every request, so removing someone's approval works at once
        if ($user?->role !== 'admin' || $user->approved_at === null) {
            abort(403, 'Admins only.');
        }

        return $next($request); // passed: continue to the controller
    }
}
