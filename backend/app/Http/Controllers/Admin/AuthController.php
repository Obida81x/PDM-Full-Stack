<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChangePasswordRequest;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Dashboard authentication with a server-side session (HttpOnly cookie + CSRF protection).
 * No token is ever handed to JavaScript, so a script injected into the page cannot steal the login.
 */
class AuthController extends Controller
{
    // ───────── CSRF cookie ─────────
    /** Does nothing but make sure the browser holds a session + CSRF cookie before it posts the login form. */
    public function csrf()
    {
        return response()->noContent();
    }
    // ───────── End of CSRF cookie ─────────

    // ───────── Login ─────────
    /** Signs in with username + password. Wrong credentials and deactivated accounts get the same answer. */
    public function login(LoginRequest $request)
    {
        $signedIn = Auth::attempt([
            'username' => trim($request->input('username')),
            'password' => $request->input('password'),
            'active' => true,
        ]);

        if (!$signedIn) {
            throw ValidationException::withMessages(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة.']);
        }

        $request->session()->regenerate(); // new session id after login (prevents session fixation)

        $user = $request->user();
        $user->forceFill(['last_login_at' => now()])->save();

        return response()->json(['user' => $user->toPanel()]);
    }
    // ───────── End of Login ─────────

    // ───────── Logout ─────────
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }
    // ───────── End of Logout ─────────

    // ───────── Me ─────────
    /** The signed-in account (the dashboard calls this on start to know whether it is logged in). */
    public function me(Request $request)
    {
        return response()->json($request->user()->toPanel());
    }
    // ───────── End of Me ─────────

    // ───────── Change password ─────────
    public function changePassword(ChangePasswordRequest $request)
    {
        $user = $request->user();

        if (!Hash::check($request->input('current'), $user->password)) {
            throw ValidationException::withMessages(['current' => 'كلمة المرور الحالية غير صحيحة.']);
        }

        $user->update(['password' => $request->input('next')]);
        $request->session()->regenerate();

        return response()->json(['ok' => true]);
    }
    // ───────── End of Change password ─────────
}
