<?php

namespace App\Livewire\Vendor;

use Livewire\Component;

class OnboardingWizard extends Component
{
    public function render()
    {
        return view('livewire.vendor.onboarding-wizard')->layout('components.layouts.app');
    }
}
