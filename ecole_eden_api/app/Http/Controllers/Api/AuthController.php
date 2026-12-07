<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    /**
     * Connexion d'un parent avec son téléphone et son code personnel.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ], [
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'code.required' => 'Le code personnel est obligatoire.',
            'code.regex' => 'Le code doit contenir exactement 6 chiffres.',
        ]);

        // Limite à 5 tentatives par numéro et par adresse IP.
        $key = 'parent-login|' . $validated['phone'] . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'message' => 'Trop de tentatives. Réessayez dans quelques instants.',
                'retry_after' => RateLimiter::availableIn($key),
            ], 429);
        }

        $user = User::where('phone', $validated['phone'])
            ->where('role', 'parent')
            ->first();

        // Un compte administrateur ne peut pas accéder à l'application parent.
        if (!$user || !Hash::check($validated['code'], $user->password)) {
            RateLimiter::hit($key, 60);

            return response()->json([
                'message' => 'Numéro de téléphone ou code personnel incorrect.',
            ], 401);
        }

        // Réinitialisation du compteur après une connexion réussie.
        RateLimiter::clear($key);

        $token = $user->createToken('ecole-eden-mobile')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie.',
            'user' => $user,
            'token' => $token,
        ]);
    }
}
