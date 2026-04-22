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

        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')->withErrors(['email' => 'Llogaria juaj është çaktivizuar.']);
        }

        // Asistent Trajneri dhe Stafi Teknik kanë qasje në route-t e Trajnerit
        if (in_array($user->role, ['assistant_trainer', 'technical_staff']) && $role === 'trainer') {
            return $next($request);
        }

        if ($user->role !== $role) {
            abort(403, 'Nuk keni akses në këtë faqe.');
        }

        return $next($request);
    }
}
