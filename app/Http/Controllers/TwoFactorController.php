<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;

class TwoFactorController extends Controller
{
    public function perfil(Request $request)
    {
        return view('perfil', ['user' => $request->user()]);
    }

    public function enable(Request $request, EnableTwoFactorAuthentication $enable)
    {
        $enable($request->user());
        return redirect('/perfil')->with('status', '2FA activado correctamente');
    }

    public function qr(Request $request)
    {
        $user = $request->user();
        if (!$user->two_factor_secret) {
            return redirect('/perfil')->with('error', 'Primero activa el 2FA');
        }
        return view('auth.two-factor-qr', [
            'qrCode'    => $user->twoFactorQrCodeSvg(),
            'secretKey' => decrypt($user->two_factor_secret),
        ]);
    }

    public function confirm(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $user = $request->user();

        $valid = app('pragmarx.google2fa')->verifyKey(
            decrypt($user->two_factor_secret),
            $request->code
        );

        if (!$valid) {
            return back()->withErrors(['code' => 'Codigo incorrecto']);
        }

        $user->two_factor_confirmed_at = now();
        $user->save();

        return redirect('/perfil')->with('status', '2FA confirmado y activo');
    }

    public function disable(Request $request, DisableTwoFactorAuthentication $disable)
    {
        $disable($request->user());
        return redirect('/perfil')->with('status', '2FA desactivado');
    }

    public function recoveryCodes(Request $request)
    {
        return view('auth.recovery-codes', [
            'codes' => json_decode(decrypt($request->user()->two_factor_recovery_codes), true)
        ]);
    }
}
