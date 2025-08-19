<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-API-Token');

        if (!$token) {
            return response()->json([
                'message' => 'Необходим API токен'
            ], 401);
        }

        $user = User::query()->where('api_token', $token)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Неверный API токен'
            ], 401);
        }

        auth()->setUser($user);

        return $next($request);
    }
}