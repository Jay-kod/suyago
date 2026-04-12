<?php

namespace App\Livewire\Rider;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Rider;
use App\Models\RiderZone;
use Illuminate\Support\Facades\Auth;

class Onboarding extends Component
{
    use WithFileUploads;

    public $currentStep = 1;

    // Step 1: Vehicle & Basic Details
    public $bike_details;
    public $plate_number;

    // Step 2: Document Uploads
    public $id_document;

    // Step 3: Zone Setup
    public $area_name;
    public $price_per_km;

    // Step 4: Bank Details
    public $bank_name;
    public $account_number;
    public $account_name;

    public function mount()
    {
        $rider = Auth::user()->rider;
        if ($rider && $rider->status !== 'onboarding') {
            return redirect()->route('dashboard');
        }
        
        if ($rider) {
            $this->bike_details = $rider->bike_details;
            $this->plate_number = $rider->plate_number;
            $this->bank_name = $rider->bank_name;
            $this->account_number = $rider->account_number;
            $this->account_name = $rider->account_name;
        }
    }

    public function nextStep()
    {
        $this->currentStep++;
    }

    public function previousStep()
    {
        $this->currentStep--;
    }

    public function submitForm()
    {
        $this->validate([
            'bike_details' => 'required|string|max:255',
            'plate_number' => 'required|string|max:50',
            'id_document' => 'required|image|max:2048',
            'area_name' => 'required|string|max:255',
            'price_per_km' => 'required|numeric|min:0',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        
        $rider = $user->rider()->firstOrCreate([
            'user_id' => $user->id,
        ], [
            'status' => 'onboarding'
        ]);

        $idDocumentPath = null;
        if ($this->id_document) {
            $path = $this->id_document->store('riders/documents', 'public');
            $idDocumentPath = '/storage/' . $path;
        }

        $rider->update([
            'bike_details' => $this->bike_details,
            'plate_number' => $this->plate_number,
            'id_document' => $idDocumentPath ?: $rider->id_document,
            'bank_name' => $this->bank_name,
            'account_number' => $this->account_number,
            'account_name' => $this->account_name,
            'status' => 'pending', // Move to pending approval
            'is_available' => false,
        ]);

        RiderZone::firstOrCreate([
            'rider_id' => $rider->id,
            'area_name' => $this->area_name,
        ], [
            'price_per_km' => $this->price_per_km,
            'night_price_per_km' => $this->price_per_km * 1.5, // Default markup
            'is_active' => true,
        ]);

        session()->flash('message', 'Onboarding completed! Your profile is pending review.');
        return redirect()->route('dashboard');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.rider.onboarding')->layout('components.layouts.app');
    }
}
