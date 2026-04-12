<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;

class SystemSettings extends Component
{
    // Financial Settings
    public $commission_rate;
    public $min_withdrawal;
    public $max_withdrawal;

    // Referral Settings
    public $referral_bonus_amount;
    public $max_referral_uses;

    // General Settings
    public $app_name;
    public $support_email;
    public $contact_phone;

    public function mount()
    {
        if (!auth()->user()->hasRole('super-admin')) {
            abort(403, 'Unauthorized action.');
        }

        $this->commission_rate = Setting::where('key', 'commission_rate')->value('value') ?? '10';
        $this->min_withdrawal = Setting::where('key', 'min_withdrawal')->value('value') ?? '1000';
        $this->max_withdrawal = Setting::where('key', 'max_withdrawal')->value('value') ?? '500000';

        $this->referral_bonus_amount = Setting::where('key', 'referral_bonus_amount')->value('value') ?? '500';
        $this->max_referral_uses = Setting::where('key', 'max_referral_uses')->value('value') ?? '5';

        $this->app_name = Setting::where('key', 'app_name')->value('value') ?? 'SuyaGo';
        $this->support_email = Setting::where('key', 'support_email')->value('value') ?? 'support@suyago.com';
        $this->contact_phone = Setting::where('key', 'contact_phone')->value('value') ?? '+2348000000000';
    }

    public function rules()
    {
        return [
            'commission_rate' => 'required|numeric|min:0|max:100',
            'min_withdrawal' => 'required|numeric|min:0',
            'max_withdrawal' => 'required|numeric|min:0|gte:min_withdrawal',
            'referral_bonus_amount' => 'required|numeric|min:0',
            'max_referral_uses' => 'required|numeric|min:0',
            'app_name' => 'required|string|max:255',
            'support_email' => 'required|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
        ];
    }

    public function save()
    {
        $this->validate();

        $settings = [
            'commission_rate' => ['value' => $this->commission_rate, 'group' => 'financial', 'description' => 'Global commission % taken from vendor and rider payouts.'],
            'min_withdrawal' => ['value' => $this->min_withdrawal, 'group' => 'financial', 'description' => 'Minimum withdrawal amount allowed in NGN.'],
            'max_withdrawal' => ['value' => $this->max_withdrawal, 'group' => 'financial', 'description' => 'Maximum withdrawal amount allowed per transaction in NGN.'],
            'referral_bonus_amount' => ['value' => $this->referral_bonus_amount, 'group' => 'referral', 'description' => 'Bonus amount awarded per successful referral conversion.'],
            'max_referral_uses' => ['value' => $this->max_referral_uses, 'group' => 'referral', 'description' => 'Maximum times a specific referral code can be used.'],
            'app_name' => ['value' => $this->app_name, 'group' => 'general', 'description' => 'System application name.'],
            'support_email' => ['value' => $this->support_email, 'group' => 'general', 'description' => 'Main customer service contact email.'],
            'contact_phone' => ['value' => $this->contact_phone, 'group' => 'general', 'description' => 'Main customer service contact phone number.'],
        ];

        foreach ($settings as $key => $data) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $data['value'],
                    'group' => $data['group'],
                    'description' => $data['description']
                ]
            );
        }

        session()->flash('success', 'Global system records updated successfully.');
    }

    public function render()
    {
        return view('livewire.admin.system-settings')->layout('layouts.admin');
    }
}
