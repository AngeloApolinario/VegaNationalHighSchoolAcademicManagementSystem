<?php

namespace App\Http\Controllers;

use App\Models\PasswordSetupToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordSetupController extends Controller
{
    public function show($token)
    {
        $record = PasswordSetupToken::where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();

        return view('auth.setup-password', compact('token'));
    }

    public function store(Request $request, $token)
    {
        $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        $record = PasswordSetupToken::where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();

        $user = $record->user;

        $user->update([
            'password' => Hash::make($request->password),
            'status' => 'active',
        ]);

        $record->delete();

        return redirect()->route('login')->with('status', 'Account verified. You may now log in.');
    }
}
