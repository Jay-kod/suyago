<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class WithdrawalApprovals extends Component
{
    public $activeTab = 'pending';

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function approve($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            session()->flash('error', 'Only pending withdrawals can be approved.');
            return;
        }

        DB::transaction(function () use ($withdrawal) {
            $wallet = $withdrawal->wallet;

            // Deduct from frozen balance
            if ($wallet->frozen_balance >= $withdrawal->amount) {
                $wallet->decrement('frozen_balance', $withdrawal->amount);
            }

            // Update withdrawal status
            $withdrawal->update(['status' => 'completed']);
        });

        session()->flash('success', "Withdrawal #W-{$withdrawal->id} has been approved and marked as completed.");
    }

    public function reject($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            session()->flash('error', 'Only pending withdrawals can be rejected.');
            return;
        }

        DB::transaction(function () use ($withdrawal) {
            $wallet = $withdrawal->wallet;

            // Return funds from frozen back to available
            if ($wallet->frozen_balance >= $withdrawal->amount) {
                $wallet->decrement('frozen_balance', $withdrawal->amount);
                $wallet->increment('available_balance', $withdrawal->amount);
            }

            // Update withdrawal status
            $withdrawal->update([
                'status' => 'failed',
                'note' => 'Rejected by administrator.'
            ]);
        });

        session()->flash('warning', "Withdrawal #W-{$withdrawal->id} has been rejected. Funds returned to user's wallet.");
    }

    public function render()
    {
        $query = Withdrawal::with('user');
        
        if ($this->activeTab === 'pending') {
            $query->where('status', 'pending');
        } else {
            $query->whereIn('status', ['completed', 'failed']);
        }

        $withdrawals = $query->latest()->get();

        $stats = [
            'pending_count' => Withdrawal::where('status', 'pending')->count(),
            'pending_volume' => Withdrawal::where('status', 'pending')->sum('amount'),
            'processed_volume' => Withdrawal::where('status', 'completed')->sum('amount'),
        ];

        return view('livewire.admin.withdrawal-approvals', [
            'withdrawals' => $withdrawals,
            'stats' => $stats
        ])->layout('layouts.app');
    }
}