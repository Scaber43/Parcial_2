<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        $key = 'login.' . $request->ip() . '.' . $request->email;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'error'       => "Acceso bloqueado. Intenta en $seconds segundos.",
                'retry_after' => $seconds,
                'intentos'    => RateLimiter::attempts($key),
            ], 429);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            RateLimiter::hit($key, 300);
            $intentos   = RateLimiter::attempts($key);
            $restantes  = 5 - $intentos;

            return response()->json([
                'error'            => 'Credenciales incorrectas',
                'intentos_fallidos' => $intentos,
                'intentos_restantes' => max(0, $restantes),
            ], 401);
        }

        RateLimiter::clear($key);
        $user  = Auth::user();
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'mensaje'  => 'Login exitoso',
            'usuario'  => $user,
            'token'    => $token,
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['mensaje' => 'Sesion cerrada']);
    }

    public function resetPassword(Request $request)
    {
        return response()->json(['mensaje' => 'Solicitud de reset recibida (limitada a 3 por hora)']);
    }

    public function rateLimitStatus(Request $request)
    {
        $key      = 'login.' . $request->ip() . '.' . $request->input('email', 'test');
        $intentos = RateLimiter::attempts($key);
        return response()->json([
            'ip'                  => $request->ip(),
            'intentos_fallidos'   => $intentos,
            'bloqueado'           => RateLimiter::tooManyAttempts($key, 5),
            'disponible_en'       => RateLimiter::availableIn($key) . ' segundos',
        ]);
    }
}
