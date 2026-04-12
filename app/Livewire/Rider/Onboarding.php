<?php

namespace App\Livewire\Rider;

use Livewire\Component;

class Onboarding extends Component
{
    public function render()
    {
        return view('livewire.rider.onboarding')->layout('components.layouts.app');
    }
}
