<?php

namespace App\Livewire\Admin\Profile;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TwoFactorSetup extends Component
{
    public $confirmingEnable = false;
    public $showingQrCode = false;
    public $showingRecoveryCodes = false;
    public $confirmingDisable = false;
    public $code = '';
    public $password = '';

    public function enableTwoFactorAuthentication()
    {
        $this->validate(['password' => 'required|current_password']);
        
        $user = Auth::user();
        $google2fa = app('pragmarx.google2fa');
        $secret = $google2fa->generateSecretKey();
        
        $user->enableTwoFactorAuthentication($secret);

        $this->showingQrCode = true;
        $this->showingRecoveryCodes = true;
        $this->confirmingEnable = false;
    }

    public function confirmTwoFactorAuthentication()
    {
        $this->validate(['code' => 'required|string']);

        $user = Auth::user();
        $google2fa = app('pragmarx.google2fa');
        
        $valid = $google2fa->verifyKey($user->getTwoFactorSecret(), $this->code);

        if ($valid) {
            $user->confirmTwoFactorAuthentication();
            $this->showingQrCode = false;
            session()->flash('success', 'Two factor authentication enabled successfully.');
        } else {
            $this->addError('code', 'The provided two-factor authentication code is invalid.');
        }
    }

    public function showRecoveryCodes()
    {
        $this->showingRecoveryCodes = true;
    }

    public function regenerateRecoveryCodes()
    {
        $user = Auth::user();
        $user->two_factor_recovery_codes = encrypt(json_encode(collect(range(1, 8))->map(function () {
            return \Illuminate\Support\Str::random(10) . '-' . \Illuminate\Support\Str::random(10);
        })->toArray()));
        $user->save();
        $this->showingRecoveryCodes = true;
    }

    public function disableTwoFactorAuthentication()
    {
        $this->validate(['password' => 'required|current_password']);
        
        Auth::user()->disableTwoFactorAuthentication();
        $this->confirmingDisable = false;
        $this->showingQrCode = false;
        $this->showingRecoveryCodes = false;
        session()->flash('success', 'Two factor authentication disabled successfully.');
    }

    public function render()
    {
        return view('livewire.admin.profile.two-factor-setup', [
            'user' => Auth::user(),
        ]);
    }
}
