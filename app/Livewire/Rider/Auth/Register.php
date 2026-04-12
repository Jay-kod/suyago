<?php

namespace App\Livewire\Rider\Auth;

use App\Models\Rider;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class Register extends Component
{
    public string $full_name = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function generateReferralCode()
    {
        do {
            $code = strtoupper('SUYA' . substr(str_shuffle(implode('', array_merge(range('A', 'Z'), range(0, 9)))), 0, 6));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    public function register()
    {
        $this->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = DB::transaction(function () {
            $user = User::create([
                'full_name' => $this->full_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'password' => Hash::make($this->password),
                'role' => 'rider',
                'status' => 'pending', 
                'referral_code' => $this->generateReferralCode(),
            ]);

            $user->assignRole('rider');

            Rider::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'is_available' => false,
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect()->intended(route('rider.onboarding'));
    }

    public function render()
    {
        return view('livewire.rider.auth.register')->layout('components.layouts.guest');
    }
}
