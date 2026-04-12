<?php

namespace App\Livewire\Admin\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Admin Login')]
#[Layout('components.layouts.guest')]
class Login extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $user = Auth::user();

            if (! $user->hasRole(['admin', 'super-admin'])) {
                Auth::logout();
                $this->addError('email', 'Unauthorized access.');
                return;
            }

            session()->regenerate();

            if ($user->hasEnabledTwoFactorAuthentication()) {
                session(['login.id' => $user->id, 'login.remember' => $this->remember]);
                Auth::logout();
                return redirect()->route('admin.two-factor');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        $this->addError('email', trans('auth.failed'));
    }

    public function render()
    {
        return view('livewire.admin.auth.login');
    }
}
