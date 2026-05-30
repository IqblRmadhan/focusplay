<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Kreait\Firebase\Factory;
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

    public function firebaseLogin(Request $request)
    {
        $request->validate([
            'idToken' => 'required',
        ]);

        $factory = (new Factory)
            ->withServiceAccount(storage_path('app/firebase/firebase_credentials.json'));

        $auth = $factory->createAuth();

        try {
            $verifiedIdToken = $auth->verifyIdToken($request->idToken);
            $uid = $verifiedIdToken->claims()->get('sub');

            $firebaseUser = $auth->getUser($uid);

            $user = User::updateOrCreate(
                ['firebase_uid' => $uid],
                [
                    'name' => $firebaseUser->displayName ?? 'User FocusPlay',
                    'email' => $firebaseUser->email,
                    'password' => Hash::make(Str::random(32)),
                    'provider' => $firebaseUser->providerData[0]->providerId ?? 'email',
                    'role' => 'parent',
                ]
            );

            Auth::login($user);

            return response()->json([
                'success' => true,
                'redirect' => route('pilih-peran'),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login gagal: ' . $e->getMessage(),
            ], 401);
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
