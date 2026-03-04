<?php

namespace App\Traits;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\FinancialRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

trait GeneratesInvoices
{
    /**
     * Generate an invoice for a patient.
     *
     * @param Patient $patient
     * @param array $items Array of items: [['description' => string, 'quantity' => int, 'unit_price' => float]]
     * @param string $status
     * @param string|null $recordedBy
     * @return Invoice
     */
    public function createInvoice(Patient $patient, array $items, string $status = 'paid', ?string $recordedBy = null)
    {
        return DB::transaction(function () use ($patient, $items, $status, $recordedBy) {
            $totalAmount = collect($items)->sum(function ($item) {
                return ($item['quantity'] ?? 1) * $item['unit_price'];
            });

            $invoice = Invoice::create([
                'patient_id' => $patient->id,
                'invoice_number' => Invoice::generateNumber(),
                'status' => $status,
                'total_amount' => $totalAmount,
                'generated_by' => Auth::id(),
            ]);

            foreach ($items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'] ?? 1,
                    'unit_price' => $item['unit_price'],
                    'total_price' => ($item['quantity'] ?? 1) * $item['unit_price'],
                ]);
            }

            // Also create a financial record for the Hospital
            FinancialRecord::create([
                'patient_id' => $patient->id,
                'payment_channel' => $status === 'paid' ? 'wallet' : 'cash', // Default assumption
                'record_type' => 'income',
                'amount' => $totalAmount,
                'reference' => $invoice->invoice_number,
                'description' => "Invoice generated for: " . collect($items)->pluck('description')->implode(', '),
                'recorded_by' => $recordedBy ?? Auth::user()->name ?? 'System',
                'recorded_at' => now(),
            ]);

            return $invoice;
        });
    }
}
