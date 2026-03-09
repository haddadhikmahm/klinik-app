<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login attempt
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        // Check if IP is rate limited
        if (LoginAttempt::isIpRateLimited($request->ip(), maxAttempts: 5, minutes: 15)) {
            return response()->json([
                'message' => 'Too many login attempts. Please try again in 15 minutes.',
            ], 429);
        }

        // Find user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            LoginAttempt::create([
                'email' => $request->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'success' => false,
                'failure_reason' => 'user_not_found',
            ]);

            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ]);
        }

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            $user->recordLoginAttempt(false, 'invalid_password');

            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ]);
        }

        // Check if 2FA is enabled
        if ($user->isTwoFactorEnabled()) {
            // Store user ID temporarily for 2FA verification
            session(['temp_user_id' => $user->id]);
            return redirect()->route('two-factor.verify');
        }

        // Login without 2FA
        Auth::login($user, $request->boolean('remember'));
        $user->recordLoginAttempt(true);

        return redirect()->intended('dashboard');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
