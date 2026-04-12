<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Transaction;
use App\Models\Wallet;
use Exception;
use Illuminate\Support\Facades\DB;

class WalletService
{
    protected OrderReferenceService $referenceService;

    public function __construct(OrderReferenceService $referenceService)
    {
        $this->referenceService = $referenceService;
    }

    /**
     * Credit a wallet directly.
     */
    public function credit(Wallet $wallet, float $amount, string $description, ?string $reference = null, ?int $orderId = null): Transaction
    {
        if ($amount <= 0) {
            throw new Exception("Credit amount must be greater than zero.");
        }

        return DB::transaction(function () use ($wallet, $amount, $description, $reference, $orderId) {
            $wallet->lockForUpdate()->find($wallet->id);

            $wallet->available_balance += $amount;
            $wallet->total_earned += $amount;
            $wallet->save();

            return Transaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => $orderId,
                'type'        => 'credit',
                'amount'      => $amount,
                'status'      => 'completed',
                'description' => $description,
                'reference'   => $reference ?? $this->referenceService->generateTransactionReference(),
            ]);
        });
    }

    /**
     * Debit a wallet directly (with balance check).
     */
    public function debit(Wallet $wallet, float $amount, string $description, ?string $reference = null, ?int $orderId = null): Transaction
    {
        if ($amount <= 0) {
            throw new Exception("Debit amount must be greater than zero.");
        }

        return DB::transaction(function () use ($wallet, $amount, $description, $reference, $orderId) {
            $wallet->lockForUpdate()->find($wallet->id);

            if ($wallet->available_balance < $amount) {
                throw new Exception("Insufficient available balance.");
            }

            $wallet->available_balance -= $amount;
            $wallet->save();

            return Transaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => $orderId,
                'type'        => 'debit',
                'amount'      => $amount,
                'status'      => 'completed',
                'description' => $description,
                'reference'   => $reference ?? $this->referenceService->generateTransactionReference(),
            ]);
        });
    }

    /**
     * Create an escrow (pending earning) for a vendor or rider temporarily holding the funds.
     */
    public function createEscrow(Wallet $wallet, float $amount, Order $order, string $description): Transaction
    {
        return DB::transaction(function () use ($wallet, $amount, $order, $description) {
            $wallet->lockForUpdate()->find($wallet->id);

            $wallet->pending_balance += $amount;
            $wallet->save();

            return Transaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => $order->id,
                'type'        => 'escrow_hold',
                'amount'      => $amount,
                'status'      => 'pending',
                'description' => $description,
                'reference'   => $this->referenceService->generateTransactionReference(),
            ]);
        });
    }

    /**
     * Release an escrow into the available balance safely.
     */
    public function releaseEscrow(Wallet $wallet, float $amount, Order $order, string $description): Transaction
    {
        return DB::transaction(function () use ($wallet, $amount, $order, $description) {
            $wallet->lockForUpdate()->find($wallet->id);

            if ($wallet->pending_balance < $amount) {
                throw new Exception("Insufficient pending balance to release this escrow.");
            }

            // Move from pending to available
            $wallet->pending_balance -= $amount;
            $wallet->available_balance += $amount;
            $wallet->total_earned += $amount;
            $wallet->save();

            // Mark previous escrow hold as completed for the order (if exists)
            Transaction::where('wallet_id', $wallet->id)
                ->where('order_id', $order->id)
                ->where('type', 'escrow_hold')
                ->where('status', 'pending')
                ->update(['status' => 'completed']);

            return Transaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => $order->id,
                'type'        => 'escrow_release',
                'amount'      => $amount,
                'status'      => 'completed',
                'description' => $description,
                'reference'   => $this->referenceService->generateTransactionReference(),
            ]);
        });
    }

    /**
     * Cancel an escrow holding (e.g. order cancelled, refund issued).
     */
    public function revertEscrow(Wallet $wallet, float $amount, Order $order, string $description): Transaction
    {
        return DB::transaction(function () use ($wallet, $amount, $order, $description) {
            $wallet->lockForUpdate()->find($wallet->id);

            if ($wallet->pending_balance < $amount) {
                throw new Exception("Insufficient pending balance to revert.");
            }

            // Reduce pending pool
            $wallet->pending_balance -= $amount;
            $wallet->save();

            // Fail previous pending escrow hold
            Transaction::where('wallet_id', $wallet->id)
                ->where('order_id', $order->id)
                ->where('type', 'escrow_hold')
                ->where('status', 'pending')
                ->update(['status' => 'failed']);

            return Transaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => $order->id,
                'type'        => 'escrow_revert',
                'amount'      => $amount,
                'status'      => 'completed', // completed reversion
                'description' => $description,
                'reference'   => $this->referenceService->generateTransactionReference(),
            ]);
        });
    }

    /**
     * Freeze funds (usually prior to a withdrawal request).
     */
    public function freezeFunds(Wallet $wallet, float $amount, string $description): Transaction
    {
        if ($amount <= 0) {
            throw new Exception("Freeze amount must be greater than zero.");
        }

        return DB::transaction(function () use ($wallet, $amount, $description) {
            $wallet->lockForUpdate()->find($wallet->id);

            if ($wallet->available_balance < $amount) {
                throw new Exception("Insufficient available balance to freeze.");
            }

            $wallet->available_balance -= $amount;
            $wallet->frozen_balance += $amount;
            $wallet->save();

            return Transaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => null,
                'type'        => 'freeze',
                'amount'      => $amount,
                'status'      => 'pending',
                'description' => $description,
                'reference'   => $this->referenceService->generateTransactionReference(),
            ]);
        });
    }

    /**
     * Deduct funds permanently from frozen state (i.e. Withdrawal successful).
     */
    public function deductFrozen(Wallet $wallet, float $amount, string $description): Transaction
    {
        return DB::transaction(function () use ($wallet, $amount, $description) {
            $wallet->lockForUpdate()->find($wallet->id);

            if ($wallet->frozen_balance < $amount) {
                throw new Exception("Insufficient frozen balance.");
            }

            $wallet->frozen_balance -= $amount;
            $wallet->total_withdrawn += $amount;
            $wallet->save();

            return Transaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => null,
                'type'        => 'withdrawal',
                'amount'      => $amount,
                'status'      => 'completed',
                'description' => $description,
                'reference'   => $this->referenceService->generateTransactionReference(),
            ]);
        });
    }

    /**
     * Unfreeze funds back to available balance (i.e. Withdrawal failed/rejected).
     */
    public function unfreezeFunds(Wallet $wallet, float $amount, string $description): Transaction
    {
        return DB::transaction(function () use ($wallet, $amount, $description) {
            $wallet->lockForUpdate()->find($wallet->id);

            if ($wallet->frozen_balance < $amount) {
                throw new Exception("Insufficient frozen balance to unfreeze.");
            }

            $wallet->frozen_balance -= $amount;
            $wallet->available_balance += $amount;
            $wallet->save();

            return Transaction::create([
                'wallet_id'   => $wallet->id,
                'order_id'    => null,
                'type'        => 'unfreeze',
                'amount'      => $amount,
                'status'      => 'completed',
                'description' => $description,
                'reference'   => $this->referenceService->generateTransactionReference(),
            ]);
        });
    }
}
