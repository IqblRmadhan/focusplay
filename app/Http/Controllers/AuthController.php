<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Kreait\Firebase\JWT\Error\IdTokenVerificationFailed;
use Kreait\Firebase\JWT\IdTokenVerifier;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function pilihPeran()
    {
        $anaks = Auth::user()
            ->anaks()
            ->orderBy('nama')
            ->get();

        return view('auth.pilih-peran', compact('anaks'));
    }

    public function firebaseLogin(Request $request, IdTokenVerifier $tokenVerifier)
    {
        $request->validate([
            'idToken' => 'required|string',
        ]);

        try {
            $claims = $tokenVerifier->verifyIdToken($request->idToken)->payload();
            $uid = $claims['sub'] ?? null;
            $email = $claims['email'] ?? null;
            $provider = $claims['firebase']['sign_in_provider'] ?? null;

            if (!is_string($uid) || $uid === '' || strlen($uid) > 128
                || !is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)
                || !in_array($provider, ['password', 'google.com'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun tidak memiliki data login yang valid.',
                ], 401);
            }

            $user = User::firstOrNew(['firebase_uid' => $uid]);
            $user->fill([
                'name' => $claims['name'] ?? 'User FocusPlay',
                'email' => $email,
                'provider' => $provider,
            ]);

            if (!$user->exists) {
                $user->password = Hash::make(Str::random(32));
                $user->role = 'parent';
            }

            $user->save();

            Auth::login($user);
            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'redirect' => route('pilih-peran'),
            ]);

        } catch (IdTokenVerificationFailed $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login tidak valid atau sudah kedaluwarsa. Silakan login lagi.',
            ], 401);
        } catch (\Exception $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Login belum bisa diproses. Silakan coba lagi.',
            ], 503);
        }
    }

    public function logout(Request $request)
    {
         Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
    }
}
