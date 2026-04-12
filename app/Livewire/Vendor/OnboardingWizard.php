<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use App\Models\Vendor;
use App\Models\Shop;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OnboardingWizard extends Component
{
    public $currentStep = 1;
    public $totalSteps = 5;

    // Form Data
    public $name = '';
    public $description = '';
    public $phone = '';
    public $address = '';
    public $latitude = '';
    public $longitude = '';
    public $years_of_service = '';
    public $bank_name = '';
    public $account_number = '';
    public $account_name = '';

    public function mount()
    {
        $user = Auth::user();
        if ($user->vendor()->exists() && $user->vendor->shops()->exists()) {
            return redirect()->route('dashboard')->with('info', 'You have already completed onboarding.');
        }
    }

    public function validateStep()
    {
        if ($this->currentStep === 1) {
            $this->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string|max:1000',
                'phone' => 'required|string|max:20',
            ]);
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'address' => 'required|string|max:500',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
            ]);
        } elseif ($this->currentStep === 3) {
            $this->validate([
                'years_of_service' => 'required|integer|min:0|max:50',
            ]);
        } elseif ($this->currentStep === 4) {
            $this->validate([
                'bank_name' => 'required|string|max:255',
                'account_number' => 'required|string|min:10|max:20',
                'account_name' => 'required|string|max:255',
            ]);
        }
    }

    public function nextStep()
    {
        $this->validateStep();
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function submit()
    {
        $this->validateStep();

        DB::transaction(function () {
            $user = Auth::user();
            
            $vendor = Vendor::firstOrCreate(
                ['user_id' => $user->id],
                ['status' => 'pending']
            );

            // Assign Vendor Role
            if (!$user->hasRole('vendor')) {
                $user->assignRole('vendor');
            }

            Shop::create([
                'vendor_id' => $vendor->id,
                'name' => $this->name,
                'slug' => Str::slug($this->name) . '-' . uniqid(),
                'description' => $this->description,
                'phone' => $this->phone,
                'address' => $this->address,
                'latitude' => $this->latitude ?: null,
                'longitude' => $this->longitude ?: null,
                'years_of_service' => $this->years_of_service,
                'bank_name' => $this->bank_name,
                // Encrypt sensitive info normally, but for now just raw or basic mapping
                'account_number' => encrypt($this->account_number),
                'account_name' => $this->account_name,
                'status' => 'pending',
                'operating_hours' => json_encode(['Mon' => '08:00 - 20:00']), // default format
            ]);
        });

        return redirect()->route('dashboard')->with('success', 'Onboarding complete! Your shop is pending approval.');
    }

    public function render()
    {
        return view('livewire.vendor.onboarding-wizard')->layout('layouts.app');
    }
}
