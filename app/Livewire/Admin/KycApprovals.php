<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;

class KycApprovals extends Component
{
    public $activeTab = 'vendors';

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function approveUser($userId)
    {
        $user = User::findOrFail($userId);
        
        // Mark user as active
        $user->update(['is_active' => true]);
        
        // Logic to dispatch Welcome / Approval Email would go here (Phase 10)
        
        session()->flash('success', "Approval successful. {$user->name} is now active on SuyaGo.");
    }

    public function rejectUser($userId)
    {
        $user = User::findOrFail($userId);
        
        // Instead of hard deleting, we might set a rejected status or simply keep is_active as false
        // and notify them. For this scope, leaving is_active = false and flashing response:
        
        // $user->delete(); // Optional: if you want to soft delete the application
        
        session()->flash('warning', "KYC application for {$user->name} has been rejected.");
    }

    public function render()
    {
        // Use Spatie's role scope to find vendors or riders pending activation
        if ($this->activeTab === 'vendors') {
            $pendingUsers = User::role('vendor')->where('is_active', false)->latest()->get();
        } else {
            $pendingUsers = User::role('rider')->where('is_active', false)->latest()->get();
        }

        // We also pass counts for the tabs
        $vendorCount = User::role('vendor')->where('is_active', false)->count();
        $riderCount = User::role('rider')->where('is_active', false)->count();

        return view('livewire.admin.kyc-approvals', [
            'pendingUsers' => $pendingUsers,
            'vendorCount' => $vendorCount,
            'riderCount' => $riderCount,
        ])->layout('layouts.app');
    }
}