<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Recovery Code Controller
 * Handle backup/recovery codes untuk 2FA (jika device hilang)
 */
class RecoveryCodeController extends Controller
{
    /**
     * Use a recovery code untuk login tanpa Google Authenticator
     */
    public function use(Request $request)
    {
        $request->validate([
            'recovery_code' => 'required|string',
        ]);

        $userId = session('temp_user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (!$user) {
            return back()->withErrors(['recovery_code' => 'Invalid recovery code']);
        }

        $recoveryCodes = json_decode($user->two_factor_recovery_codes, true) ?? [];

        // Check if code exists in recovery codes
        $codeIndex = array_search($request->recovery_code, $recoveryCodes);

        if ($codeIndex === false) {
            return back()->withErrors(['recovery_code' => 'Invalid recovery code']);
        }

        // Remove used code
        unset($recoveryCodes[$codeIndex]);
        $user->update([
            'two_factor_recovery_codes' => json_encode(array_values($recoveryCodes)),
        ]);

        // Login the user
        Auth::login($user);
        session(['2fa_verified' => true]);
        session()->forget('temp_user_id');

        return redirect('dashboard')->with('warning', 'Recovery code digunakan! Harap regenerate 2FA recovery codes di Security Settings.');
    }

    /**
     * Regenerate recovery codes
     */
    public function regenerate(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        if (!\Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah']);
        }

        $newCodes = \App\Services\TwoFactorService::generateRecoveryCodes();

        $user->update([
            'two_factor_recovery_codes' => json_encode($newCodes),
        ]);

        return back()->with('success', 'Recovery codes berhasil di-regenerate!')
            ->with('recovery_codes', $newCodes);
    }
}
