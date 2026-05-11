<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
{
    /** @var \App\Models\User $user */
    $user = $request->user(); // ← troca aqui

    if (!$user) {
        return redirect()->route('login');
    }

    if (!in_array($user->role, ['user', 'admin'])) {
        abort(403, 'Acesso negado.');
    }

    return $next($request);
}
}