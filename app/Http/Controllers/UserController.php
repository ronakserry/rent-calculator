<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors([
                    'username' => 'نام کاربری یا رمز عبور اشتباه است.',
                ], 'login')
                ->withInput($request->only('username'));
        }

        $token = Str::random(64);

        $user->login_token = hash('sha256', $token);
        $user->save();

        return redirect()->route('home')->withCookie(
            cookie(
                'login_token',
                $token,
                60 * 24 * 7,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'Lax'
            )
        );
    }

    public function logout(Request $request)
    {
        $token = $request->cookie('login_token');

        if ($token) {
            User::where('login_token', hash('sha256', $token))
                ->update(['login_token' => null]);
        }

        return redirect()->route('home')
            ->withCookie(cookie()->forget('login_token'));
    }
}
