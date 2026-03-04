<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class WebhookController extends Controller
{
    public function handleZainpay(Request $request)
    {
        Log::info('Zainpay Webhook Received', $request->all());

        // 1. Basic Verification (Simplified for now)
        // In production, verify the signature and IP
        
        $payload = $request->all();
        $event = $payload['event'] ?? null;
        
        if ($event !== 'transaction.success') {
            return response()->json(['message' => 'Event ignored'], 200);
        }

        $data = $payload['data'] ?? [];
        $accountNumber = $data['accountNumber'] ?? null;
        $amount = $data['amount'] ?? 0;
        $reference = $data['txnRef'] ?? null;

        if (!$accountNumber || $amount <= 0) {
            return response()->json(['message' => 'Invalid data'], 400);
        }

        // 2. Find Wallet
        $wallet = Wallet::where('virtual_account_number', $accountNumber)->first();

        if (!$wallet) {
            Log::warning("No wallet found for virtual account: {$accountNumber}");
            return response()->json(['message' => 'Account not found'], 404);
        }

        // 3. Prevent Duplicate Processing
        $exists = WalletTransaction::where('reference', $reference)->exists();
        if ($exists) {
            return response()->json(['message' => 'Already processed'], 200);
        }

        // 4. Update Wallet & Log Transaction
        DB::transaction(function () use ($wallet, $amount, $reference, $data) {
            $wallet->increment('balance', $amount);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'transaction_type' => 'credit',
                'payment_method' => 'bank_transfer',
                'reference' => $reference,
                'status' => 'success',
                'description' => 'Zainpay Bank Transfer Top-up',
                'transacted_at' => now(),
            ]);

            // Optional: Create a Financial Record for the Hospital
            \App\Models\FinancialRecord::create([
                'patient_id' => $wallet->patient_id,
                'payment_channel' => 'zainpay',
                'record_type' => 'income',
                'amount' => $amount,
                'reference' => $reference,
                'description' => "Wallet Top-up via Zainpay (VA: {$wallet->virtual_account_number})",
                'recorded_by' => 'Zainpay Webhook',
                'recorded_at' => now(),
            ]);
        });

        return response()->json(['message' => 'Wallet credited successfully'], 200);
    }
}
