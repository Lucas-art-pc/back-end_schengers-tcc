<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApprovedTeacher
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $user = $request->user();

        // Se não estiver autenticado → deixa o Sanctum tratar isso
        if (!$user) {
            return $next($request);
        }

        // Se não existir teacher vinculado
        if (!$user->teacher || $user->teacher->status_teacher !== 'aprovado') {
            return response()->json([
                'message' => 'Acesso negado. Seu currículo ainda não foi aprovado.'
            ], 403);
        }

        return $next($request);
    }

}
