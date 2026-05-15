<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Não autenticado.');
        }

        // Se não existir o método isAdmin, bloqueia com segurança
        if (!method_exists($user, 'isAdmin') || !call_user_func([$user, 'isAdmin'])) {
            abort(403, 'Acesso negado: apenas administradores.');
        }

        return $next($request);
    }
}
