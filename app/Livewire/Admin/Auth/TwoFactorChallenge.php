<?php

namespace App\Livewire\Admin\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Two-Factor Challenge')]
#[Layout('components.layouts.guest')]
class TwoFactorChallenge extends Component
{
    public $code = '';
    public $recovery_code = '';
    public $useRecoveryCode = false;

    public function mount()
    {
        if (! session()->has('login.id')) {
            return redirect()->route('admin.login');
        }
    }

    public function toggleRecovery()
    {
        $this->useRecoveryCode = ! $this->useRecoveryCode;
        $this->code = '';
        $this->recovery_code = '';
    }

    public function verify()
    {
        $userId = session('login.id');
        $user = User::find($userId);

        if (! $user) {
            return redirect()->route('admin.login');
        }

        if ($this->useRecoveryCode) {
            $this->validate(['recovery_code' => ['required', 'string']]);

            $recoveryCodes = $user->recoveryCodes();
            if (in_array($this->recovery_code, $recoveryCodes)) {
                // Remove the used recovery code
                $recoveryCodes = array_values(array_diff($recoveryCodes, [$this->recovery_code]));
                $user->two_factor_recovery_codes = encrypt(json_encode($recoveryCodes));
                $user->save();

                Auth::login($user, session('login.remember', false));
                session()->forget(['login.id', 'login.remember']);
                return redirect()->intended(route('admin.dashboard'));
            }

            $this->addError('recovery_code', 'The provided recovery code is invalid.');
            return;
        }

        $this->validate(['code' => ['required', 'string']]);
        
        $google2fa = app('pragmarx.google2fa');
        $valid = $google2fa->verifyKey($user->getTwoFactorSecret(), $this->code);

        if ($valid) {
            Auth::login($user, session('login.remember', false));
            session()->forget(['login.id', 'login.remember']);
            return redirect()->intended(route('admin.dashboard'));
        }

        $this->addError('code', 'The provided two-factor authentication code is invalid.');
    }

    public function render()
    {
        return view('livewire.admin.auth.two-factor-challenge');
    }
}
