<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Str;

class OrderReferenceService
{
    /**
     * Generate a unique order reference.
     * Format: ORD-YYYYMMDD-ABC123XYZ
     *
     * @return string
     */
    public function generateOrderReference(): string
    {
        do {
            $reference = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(9));
        } while (Order::where('order_reference', $reference)->exists());

        return $reference;
    }

    /**
     * Generate a unique transaction reference for payments/wallet movements.
     * Format: TXN-YYYYMMDD-ABC123XYZ
     *
     * @return string
     */
    public function generateTransactionReference(): string
    {
        do {
            $reference = 'TXN-' . date('Ymd') . '-' . strtoupper(Str::random(9));
        } while (Transaction::where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * Generate an idempotent reference based on an idempotency key.
     * Useful for preventing duplicate operations.
     *
     * @param string $idempotencyKey
     * @param string $prefix
     * @return string
     */
    public function generateIdempotentReference(string $idempotencyKey, string $prefix = 'IDMP'): string
    {
        return $prefix . '-' . hash('xxh32', $idempotencyKey);
    }
}
