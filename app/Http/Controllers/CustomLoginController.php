<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;

class CustomLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showQr(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email introuvable'
            ])->withInput();
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Mot de passe incorrect'
            ])->withInput();
        }

        $google2fa = new Google2FA();

        if (empty($user->two_factor_secret)) {
            $user->two_factor_secret = $google2fa->generateSecretKey();
            $user->save();
        }

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $user->two_factor_secret
        );

        $qrCodeImage = '<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrCodeUrl) . '" alt="QR Code">';

        return view('auth.login', [
            'showQr' => true,
            'qrCodeImage' => $qrCodeImage,
            'email' => $request->email,
            'password' => $request->password,
        ]);
    }

    public function verify2fa(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'one_time_password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email introuvable'
            ])->withInput();
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Mot de passe incorrect'
            ])->withInput();
        }

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey(
            $user->two_factor_secret,
            $request->one_time_password
        );

        if (!$valid) {
            $qrCodeUrl = $google2fa->getQRCodeUrl(
                config('app.name'),
                $user->email,
                $user->two_factor_secret
            );

            $qrCodeImage = '<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrCodeUrl) . '" alt="QR Code">';

            return view('auth.login', [
                'showQr' => true,
                'qrCodeImage' => $qrCodeImage,
                'email' => $request->email,
                'password' => $request->password,
            ])->withErrors([
                'one_time_password' => 'Code Google Authenticator incorrect'
            ]);
        }

        Auth::login($user);

      if ($user->role == 'admin') {
    return redirect('/liste-admin'); //  ici
} elseif ($user->role == 'medecin') {
    return redirect('/dashboard-medecin');
} elseif ($user->role == 'patient') {
    return redirect('/dashboard-patient');
}

return redirect('/');
}
}