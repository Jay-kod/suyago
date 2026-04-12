<?php

namespace App\Livewire\Rider;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ZoneConfigurator extends Component
{
    public $baseRate = 100;
    public $nightPricingEnabled = false;
    public $nightMultiplier = 1.0;
    public $selectedZones = [];

    // Mock Keffi zones
    public $availableZones = [
        'keffi_central' => 'Keffi Central',
        'nsuk_campus' => 'NSUK Campus',
        'angwan_waje' => 'Angwan Waje',
        'tudun_wada' => 'Tudun Wada',
        'high_court' => 'High Court Area'
    ];

    public function mount()
    {
        $rider = Auth::user();
        
        // Mock current saved states
        $this->selectedZones = ['keffi_central', 'nsuk_campus'];
        $this->nightPricingEnabled = false;
        $this->nightMultiplier = 1.5; // default 1.5x
    }

    public function requestNightPricing()
    {
        $this->validate([
            'nightMultiplier' => 'required|numeric|min:1.1|max:3.0',
        ]);

        $this->nightPricingEnabled = true;
        
        // Normally this drops into a database or Admin approval queue
        session()->flash('night_success', 'Night pricing enabled! Multiplier set to ' . $this->nightMultiplier . 'x.');
    }

    public function disableNightPricing()
    {
        $this->nightPricingEnabled = false;
        session()->flash('night_success', 'Night pricing has been disabled.');
    }

    public function saveZones()
    {
        $this->validate([
            'selectedZones' => 'required|array|min:1',
        ]);

        session()->flash('zone_success', 'Active delivery zones updated successfully!');
    }

    public function render()
    {
        return view('livewire.rider.zone-configurator')->layout('layouts.app');
    }
}