<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ParentPinController extends Controller
{
   public function show()
{
    session()->forget('parent_pin_verified');

    return view('parent-pin.index');
}

  public function verify(Request $request)
{
    $request->validate([
        'pin' => 'required|digits:4',
    ]);

    $user = Auth::user();

    if (!$user->parent_pin) {
        $user->update([
            'parent_pin' => Hash::make($request->pin),
        ]);

        session()->forget('parent_pin_verified');

        return redirect()->route('anak.index')
            ->with('success', 'PIN dashboard berhasil dibuat. Silakan buka dashboard dan masukkan PIN.');
    }

    if (!Hash::check($request->pin, $user->parent_pin)) {
        return back()->with('error', 'PIN salah.');
    }

    session(['parent_pin_verified' => true]);

    return redirect()->route('dashboard');
}

    public function edit()
    {
        return view('parent-pin.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'pin_lama' => 'required|digits:4',
            'pin_baru' => 'required|digits:4',
            'konfirmasi_pin' => 'required|same:pin_baru',
        ]);

        $user = Auth::user();

        if (!$user->parent_pin || !Hash::check($request->pin_lama, $user->parent_pin)) {
            return back()->with('error', 'PIN lama salah.');
        }

        $user->update([
            'parent_pin' => Hash::make($request->pin_baru),
        ]);

        session(['parent_pin_verified' => true]);

        return redirect()->route('dashboard')
            ->with('success', 'PIN berhasil diganti.');
    }

    public function lock()
    {
        session()->forget('parent_pin_verified');

        return redirect()->route('parent-pin.show');
    }
}