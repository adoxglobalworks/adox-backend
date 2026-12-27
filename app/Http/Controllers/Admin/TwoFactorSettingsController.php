<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorSettingsController extends BaseController
{
    public function show(Request $request): View
    {
        $this->seoInfo('Two-Factor Authentication', 'Google Authenticator 2FA');

        $user = $request->user();
        $qrCodeSvg = null;

        if (!empty($user->two_factor_secret) && !$user->hasTwoFactorEnabled()) {
            $google2fa = new Google2FA();
            $otpAuthUrl = $google2fa->getQRCodeUrl(
                config('app.name', 'Adox Global'),
                $user->email,
                $user->two_factor_secret
            );

            $renderer = new ImageRenderer(
                new RendererStyle(220),
                new SvgImageBackEnd()
            );
            $writer = new Writer($renderer);
            $qrCodeSvg = $writer->writeString($otpAuthUrl);
        }

        return view('admin.security.two-factor', [
            'user'          => $user,
            'qrCodeSvg'     => $qrCodeSvg,
            'recoveryCodes' => session('recovery_codes', $user->two_factor_recovery_codes ?? []),
        ]);
    }

    public function enable(Request $request): RedirectResponse
    {
        $user = $request->user();
        $google2fa = new Google2FA();

        $user->forceFill([
            'two_factor_secret'         => $google2fa->generateSecretKey(),
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at'   => null,
        ])->save();

        return redirect()
            ->route('admin.two-factor.show')
            ->with('status', 'Scan the QR code with Google Authenticator and enter the 6-digit code to confirm.');
    }

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if (empty($user->two_factor_secret)) {
            return redirect()->route('admin.two-factor.show')
                ->withErrors(['code' => 'Two-factor setup has not been started.']);
        }

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($user->two_factor_secret, $request->string('code')->toString());

        if (!$valid) {
            return back()->withErrors([
                'code' => 'Invalid authentication code. Please try again.',
            ]);
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_confirmed_at'   => now(),
            'two_factor_recovery_codes' => $recoveryCodes,
        ])->save();

        return redirect()
            ->route('admin.two-factor.show')
            ->with('success', 'Two-factor authentication is now enabled.')
            ->with('recovery_codes', $recoveryCodes);
    }

    public function regenerateRecoveryCodes(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (!Hash::check($request->string('password')->toString(), $user->password)) {
            return back()->withErrors([
                'password' => 'The provided password is incorrect.',
            ]);
        }

        $recoveryCodes = $this->generateRecoveryCodes();

        $user->forceFill([
            'two_factor_recovery_codes' => $recoveryCodes,
        ])->save();

        return redirect()
            ->route('admin.two-factor.show')
            ->with('success', 'Recovery codes regenerated. Save them in a safe place.')
            ->with('recovery_codes', $recoveryCodes);
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();

        if (!Hash::check($request->string('password')->toString(), $user->password)) {
            return back()->withErrors([
                'password' => 'The provided password is incorrect.',
            ]);
        }

        $user->forceFill([
            'two_factor_secret'         => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at'   => null,
        ])->save();

        return redirect()
            ->route('admin.two-factor.show')
            ->with('success', 'Two-factor authentication has been disabled.');
    }

    /**
     * @return list<string>
     */
    protected function generateRecoveryCodes(): array
    {
        $codes = [];

        for ($i = 0; $i < 8; $i++) {
            $codes[] = Str::upper(Str::random(5)) . '-' . Str::upper(Str::random(5));
        }

        return $codes;
    }
}
