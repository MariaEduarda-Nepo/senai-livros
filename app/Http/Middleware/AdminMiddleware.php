<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
{
    /** @var \App\Models\User $user */
    $user = $request->user(); // ← troca aqui

    if (!$user || !$user->isAdmin()) {
        abort(403, 'Acesso negado. Apenas administradores.');
    }

    return $next($request);
}
}