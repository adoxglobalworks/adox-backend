<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorChallengeController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('2fa:user:id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('2fa:user:id');

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);

        if (!$user || !$user->hasTwoFactorEnabled()) {
            $request->session()->forget(['2fa:user:id', '2fa:remember', '2fa:intended']);
            return redirect()->route('login');
        }

        $request->validate([
            'code'          => ['nullable', 'string'],
            'recovery_code' => ['nullable', 'string'],
        ]);

        $verified = false;
        $code = trim((string) $request->input('code', ''));
        $recoveryCode = strtoupper(trim((string) $request->input('recovery_code', '')));

        if ($code !== '') {
            $google2fa = new Google2FA();
            $verified = $google2fa->verifyKey($user->two_factor_secret, $code);
        } elseif ($recoveryCode !== '') {
            $codes = $user->two_factor_recovery_codes ?? [];
            $index = array_search($recoveryCode, array_map('strtoupper', $codes), true);

            if ($index !== false) {
                unset($codes[$index]);
                $user->forceFill([
                    'two_factor_recovery_codes' => array_values($codes),
                ])->save();
                $verified = true;
            }
        }

        if (!$verified) {
            return back()->withErrors([
                'code' => 'Invalid authentication or recovery code.',
            ]);
        }

        $remember = (bool) $request->session()->pull('2fa:remember', false);
        $intended = $request->session()->pull('2fa:intended', route('admin.admin.dahboard', absolute: false));
        $request->session()->forget('2fa:user:id');

        Auth::guard('web')->login($user, $remember);
        $request->session()->regenerate();

        return redirect()->to($intended);
    }
}
