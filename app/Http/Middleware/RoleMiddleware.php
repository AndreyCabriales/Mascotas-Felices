<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $roles): Response
    {
         if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Si guardas role como string
        $allowed = explode('|', $roles);
        if (in_array($user->role, $allowed)) {
            return $next($request);
        }

        // Si usas is_admin booleano, podrías usar:
        // if ($roles === 'admin' && $user->is_admin) return $next($request);

        // Opciones: abort(403) o redirigir a página no autorizada / home
        abort(403, 'No autorizado.');
    }
}
