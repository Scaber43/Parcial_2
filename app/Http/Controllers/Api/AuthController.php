<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user  = Auth::user();
            $token = $user->createToken('api-token')->plainTextToken;

            AuditoriaService::log('LOGIN_EXITOSO', ['email' => $request->email]);
            AuditoriaService::security('LOGIN_EXITOSO', 'info', ['email' => $request->email]);

            return response()->json(['usuario' => $user, 'token' => $token], 200);
        }

        AuditoriaService::security('LOGIN_FALLIDO', 'warning', ['email_intento' => $request->email]);

        return response()->json(['error' => 'Credenciales incorrectas'], 401);
    }

    public function logout(Request $request)
    {
        AuditoriaService::log('LOGOUT', ['email' => $request->user()->email]);
        $request->user()->currentAccessToken()->delete();
        return response()->json(['mensaje' => 'Sesion cerrada']);
    }

    public function cambiarPassword(Request $request)
    {
        $request->validate(['password_actual' => 'required', 'password_nuevo' => 'required|min:8']);

        if (!Hash::check($request->password_actual, $request->user()->password)) {
            AuditoriaService::security('CAMBIO_PASSWORD_FALLIDO', 'warning', ['usuario' => $request->user()->email]);
            return response()->json(['error' => 'Password actual incorrecto'], 401);
        }

        $request->user()->update(['password' => Hash::make($request->password_nuevo)]);
        AuditoriaService::log('CAMBIO_PASSWORD', ['email' => $request->user()->email]);
        AuditoriaService::security('CAMBIO_PASSWORD_EXITOSO', 'info', ['email' => $request->user()->email]);

        return response()->json(['mensaje' => 'Password actualizado']);
    }
}
