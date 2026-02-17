<?php

namespace App\Services;

use Illuminate\Support\Str;

class PaymentService
{
    public function process($amount)
    {
        // Simple mock logic:
        // Always succeed unless amount is negative or 0
        if ($amount <= 0) {
            return (object) [
                'success' => false,
                'message' => 'Invalid amount',
                'transaction_id' => null,
            ];
        }

        return (object) [
            'success' => true,
            'message' => 'Payment processed successfully',
            'transaction_id' => (string) Str::uuid(),
        ];
    }
}
