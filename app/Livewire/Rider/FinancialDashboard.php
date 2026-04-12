<?php

namespace App\Livewire\Rider;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Withdrawal;

class FinancialDashboard extends Component
{
    public $amountToWithdraw;
    public $withdrawalNote;

    public function requestWithdrawal()
    {
        $this->validate([
            'amountToWithdraw' => 'required|numeric|min:500',
        ]);

        $rider = Auth::user();
        $wallet = $rider->wallet;

        if (!$wallet || $wallet->available_balance < $this->amountToWithdraw) {
            session()->flash('withdrawal_error', 'Insufficient available balance.');
            return;
        }

        DB::transaction(function () use ($wallet, $rider) {
            // Deduct from available, add to frozen
            $wallet->decrement('available_balance', $this->amountToWithdraw);
            $wallet->increment('frozen_balance', $this->amountToWithdraw);

            // Record the withdrawal request
            Withdrawal::create([
                'user_id' => $rider->id,
                'wallet_id' => $wallet->id,
                'amount' => $this->amountToWithdraw,
                'status' => 'pending',
                'payout_method' => 'bank_transfer',
                'account_details' => $rider->riderProfile->bank_account_number ?? 'N/A', // Assume riderProfile has bank details
                'note' => $this->withdrawalNote,
            ]);
        });

        $this->reset(['amountToWithdraw', 'withdrawalNote']);
        session()->flash('withdrawal_success', 'Withdrawal request submitted successfully.');
    }

    public function render()
    {
        $rider = Auth::user();
        $wallet = $rider->wallet;
        $recentWithdrawals = Withdrawal::where('user_id', $rider->id)->latest()->take(5)->get();

        return view('livewire.rider.financial-dashboard', [
            'wallet' => $wallet,
            'recentWithdrawals' => $recentWithdrawals
        ])->layout('layouts.app');
    }
}