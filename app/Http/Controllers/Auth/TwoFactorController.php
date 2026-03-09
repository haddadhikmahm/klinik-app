<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    /**
     * Show 2FA verification form
     */
    public function showVerifyForm()
    {
        if (!session('temp_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-verify');
    }

    /**
     * Verify 2FA code
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $userId = session('temp_user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (!$user) {
            return back()->withErrors(['code' => 'Invalid 2FA code']);
        }

        // Verify the TOTP code
        if (!TwoFactorService::verifyCode($user->two_factor_secret, $request->code)) {
            $user->recordLoginAttempt(false, '2fa_failed');
            return back()->withErrors(['code' => 'Invalid 2FA code. Please try again.']);
        }

        // Mark 2FA as verified in session
        session(['2fa_verified' => true]);
        session()->forget('temp_user_id');

        // Login the user
        Auth::login($user);
        $user->recordLoginAttempt(true);

        return redirect()->intended('dashboard');
    }

    /**
     * Show 2FA setup page
     */
    public function showSetupForm()
    {
        $this->middleware('auth');

        $user = Auth::user();

        if ($user->isTwoFactorEnabled()) {
            return redirect()->route('security.settings');
        }

        // Generate new secret
        $secret = TwoFactorService::generateSecret();
        $qrCodeUrl = TwoFactorService::getQrCodeUrl($secret, $user->email);

        return view('auth.two-factor-setup', [
            'qrCodeUrl' => $qrCodeUrl,
            'secret' => $secret,
            'recoveryCodes' => TwoFactorService::generateRecoveryCodes(),
        ]);
    }

    /**
     * Confirm 2FA setup
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'secret' => 'required|string',
            'code' => 'required|digits:6',
        ]);

        $user = Auth::user();

        // Verify the code
        if (!TwoFactorService::verifyCode($request->secret, $request->code)) {
            return back()->withErrors(['code' => 'Invalid code. Please check your authenticator app.']);
        }

        // Store the secret and recovery codes
        $user->update([
            'two_factor_secret' => $request->secret,
            'two_factor_recovery_codes' => json_encode(TwoFactorService::generateRecoveryCodes()),
            'two_factor_confirmed_at' => now(),
        ]);

        return redirect()->route('security.settings')->with('success', '2FA berhasil diaktifkan!');
    }

    /**
     * Disable 2FA
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        if (!\Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah']);
        }

        $user->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);

        return back()->with('success', '2FA berhasil dinonaktifkan!');
    }
}
