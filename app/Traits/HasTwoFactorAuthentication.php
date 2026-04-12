<?php

namespace App\Traits;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Str;

trait HasTwoFactorAuthentication
{
    /**
     * Enable two factor authentication for the user.
     *
     * @param  string  $secret
     * @return void
     */
    public function enableTwoFactorAuthentication($secret)
    {
        $this->two_factor_secret = encrypt($secret);
        
        $recoveryCodes = collect(range(1, 8))->map(function () {
            return Str::random(10) . '-' . Str::random(10);
        })->toArray();
        
        $this->two_factor_recovery_codes = encrypt(json_encode($recoveryCodes));
        $this->save();
    }

    /**
     * Disable two factor authentication for the user.
     *
     * @return void
     */
    public function disableTwoFactorAuthentication()
    {
        $this->two_factor_secret = null;
        $this->two_factor_recovery_codes = null;
        $this->two_factor_confirmed_at = null;
        $this->save();
    }

    /**
     * Confirm two factor authentication for the user.
     *
     * @return void
     */
    public function confirmTwoFactorAuthentication()
    {
        $this->two_factor_confirmed_at = now();
        $this->save();
    }

    /**
     * Determine if two factor authentication is enabled and confirmed.
     *
     * @return bool
     */
    public function hasEnabledTwoFactorAuthentication()
    {
        return ! is_null($this->two_factor_secret) &&
               ! is_null($this->two_factor_confirmed_at);
    }

    /**
     * Get the user's two factor authentication recovery codes.
     *
     * @return array
     */
    public function recoveryCodes()
    {
        if (! $this->two_factor_recovery_codes) {
            return [];
        }

        return json_decode(decrypt($this->two_factor_recovery_codes), true);
    }
    
    /**
     * Get decrypted secret.
     */
    public function getTwoFactorSecret()
    {
        return $this->two_factor_secret ? decrypt($this->two_factor_secret) : null;
    }

    /**
     * Get the regular SVG string for the given setup secret.
     */
    public function twoFactorQrCodeSvg($secret = null)
    {
        $google2fa = app('pragmarx.google2fa');
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name', 'SuyaGo'),
            $this->email,
            $secret ?? $this->getTwoFactorSecret()
        );

        $renderer = new ImageRenderer(
            new RendererStyle(192, 0, null, null, \BaconQrCode\Renderer\Color\Rgb::black(), \BaconQrCode\Renderer\Color\Rgb::white()),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        return $writer->writeString($qrCodeUrl);
    }
}
