<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Dispute;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DisputeResolution extends Component
{
    public $activeTab = 'active'; // active, resolved
    public $selectedDisputeId = null;
    public $adminNote = '';

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->closeModal();
    }

    public function openDisputeModal($id)
    {
        $this->selectedDisputeId = $id;
        $this->adminNote = '';
    }

    public function closeModal()
    {
        $this->selectedDisputeId = null;
        $this->adminNote = '';
    }

    public function processRefundAndResolve()
    {
        $dispute = Dispute::findOrFail($this->selectedDisputeId);
        
        DB::transaction(function () use ($dispute) {
            // Mocking Refund Logic: Safely interact with wallets/DB here
            // In a real app we'd initiate a Paystack refund or a Customer Wallet credit
            
            // Mark the order itself as 'cancelled' or 'refunded' if needed
            if ($dispute->order) {
                $dispute->order->update(['status' => 'cancelled']);
            }

            // Close the dispute
            $dispute->update([
                'status' => 'resolved',
            ]);
        });

        session()->flash('success', "Dispute #DS-{$dispute->id} successfully resolved. Full refund initiated.");
        $this->closeModal();
    }

    public function dismissDispute()
    {
        $dispute = Dispute::findOrFail($this->selectedDisputeId);

        $dispute->update([
            'status' => 'resolved',
        ]);

        session()->flash('warning', "Dispute #DS-{$dispute->id} dismissed with no further action.");
        $this->closeModal();
    }

    public function render()
    {
        $query = Dispute::with(['order.vendor', 'customer']);
        
        if ($this->activeTab === 'resolved') {
            $query->where('status', 'resolved');
        } else {
            $query->whereIn('status', ['open', 'investigating', 'pending']);
        }

        $disputes = $query->latest()->get();
        $selectedDispute = $this->selectedDisputeId ? Dispute::with(['order.vendor', 'customer'])->find($this->selectedDisputeId) : null;

        return view('livewire.admin.dispute-resolution', [
            'disputes' => $disputes,
            'selectedDispute' => $selectedDispute
        ])->layout('layouts.app');
    }
}