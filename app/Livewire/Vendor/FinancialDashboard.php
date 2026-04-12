<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\Wallet;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Auth;

class FinancialDashboard extends Component
{
    use WithPagination;

    public $wallet;
    
    // Withdrawal Form
    public $amountToWithdraw;
    public $bankName;
    public $accountNumber;
    public $accountName;
    
    public $showWithdrawalModal = false;

    public function mount()
    {
        // First get the user. Provide fallback to ensure an empty wallet exists 
        // to prevent null reference errors on load.
        $user = Auth::user();
        $this->wallet = $user->wallet()->firstOrCreate(
            [],
            [
                'available_balance' => 0.00,
                'pending_balance' => 0.00,
                'frozen_balance' => 0.00,
                'total_earned' => 0.00,
                'total_withdrawn' => 0.00,
            ]
        );
    }

    public function requestWithdrawal()
    {
        $this->validate([
            'amountToWithdraw' => ['required', 'numeric', 'min:1000', 'max:' . $this->wallet->available_balance],
            'bankName' => ['required', 'string', 'max:255'],
            'accountNumber' => ['required', 'string', 'max:50'],
            'accountName' => ['required', 'string', 'max:255'],
        ], [
            'amountToWithdraw.max' => 'Insufficient available balance.',
            'amountToWithdraw.min' => 'Minimum withdrawal amount is ₦1,000.',
        ]);

        // Fee simulation or calculation logic
        $fee = 50.00; 
        $netAmount = $this->amountToWithdraw - $fee;

        if ($netAmount <= 0) {
            $this->addError('amountToWithdraw', 'Amount after fee must be greater than 0.');
            return;
        }

        // DB Transaction for safety
        \Illuminate\Support\Facades\DB::transaction(function () use ($fee, $netAmount) {
            // Deduct available, add to frozen
            $this->wallet->available_balance -= $this->amountToWithdraw;
            $this->wallet->frozen_balance += $this->amountToWithdraw;
            $this->wallet->save();

            // Create record
            $this->wallet->withdrawals()->create([
                'amount' => $this->amountToWithdraw,
                'fee' => $fee,
                'net_amount' => $netAmount,
                'bank_name' => $this->bankName,
                'account_number' => $this->accountNumber,
                'account_name' => $this->accountName,
                'status' => 'pending',
                'initiated_at' => now(),
            ]);

            // Add transaction log
            $this->wallet->transactions()->create([
                'type' => 'withdrawal',
                'amount' => $this->amountToWithdraw,
                'status' => 'pending',
                'description' => "Withdrawal request to {$this->bankName}",
                'reference' => 'WD-' . strtoupper(uniqid()),
            ]);
        });

        $this->showWithdrawalModal = false;
        $this->reset(['amountToWithdraw', 'bankName', 'accountNumber', 'accountName']);
        $this->wallet->refresh();
        session()->flash('message', 'Withdrawal request submitted successfully.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.vendor.financial-dashboard', [
            'recentTransactions' => $this->wallet->transactions()->latest()->take(5)->get(),
            'recentWithdrawals' => $this->wallet->withdrawals()->latest()->take(5)->get(),
        ]);
    }
}
