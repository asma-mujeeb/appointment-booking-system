<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    /**
     * Mock payment processor — logs to storage/logs/payments.log
     * Replace with Stripe/PayPal in production.
     */
    public function processPayment(Payment $payment, array $paymentData): bool
    {
        // Mock payment processing
        $success = rand(1, 10) > 1; // 90% success rate

        if ($success) {
            $payment->update([
                'status' => 'completed',
                'transaction_id' => 'mock_' . uniqid(),
                'paid_at' => now(),
            ]);

            Log::channel('payments')->info("Payment completed: {$payment->id} - {$payment->amount} {$payment->currency}");
            return true;
        } else {
            $payment->update(['status' => 'failed']);
            Log::channel('payments')->info("Payment failed: {$payment->id}");
            return false;
        }
    }

    public function refundPayment(Payment $payment): bool
    {
        if ($payment->status !== 'completed') {
            return false;
        }

        $payment->update(['status' => 'refunded']);
        Log::channel('payments')->info("Payment refunded: {$payment->id}");
        return true;
    }
}