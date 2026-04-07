<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            abort(403, 'Nuk keni akses në këtë faqe.');
        }

        $user = auth()->user();

        // Asistent Trajneri ka qasje në të njëjtat route si Trajneri
        if ($user->role === 'assistant_trainer' && $role === 'trainer') {
            return $next($request);
        }

        if ($user->role !== $role) {
            abort(403, 'Nuk keni akses në këtë faqe.');
        }

        return $next($request);
    }
}
