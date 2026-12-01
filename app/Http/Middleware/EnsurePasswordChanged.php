<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user
            && $user->must_change_password
            && ! $request->routeIs('filament.admin.auth.profile')
            && ! str_starts_with($request->path(), 'admin/profile')
        ) {
            return redirect('/admin/profile');
        }

        return $next($request);
    }
}
