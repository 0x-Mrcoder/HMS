<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['patient', 'generator'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('hospital_id', 'like', "%{$search}%");
            })->orWhere('invoice_number', 'like', "%{$search}%");
        }

        $invoices = $query->paginate(20)->withQueryString();

        return view('accounts.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient.wallet', 'items', 'generator']);
        return view('accounts.invoices.show', compact('invoice'));
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['patient', 'items']);
        return view('accounts.invoices.print', compact('invoice'));
    }

    public function markAsPaid(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Invoice already paid.');
        }

        $patient = $invoice->patient;
        
        DB::transaction(function () use ($invoice, $patient) {
            // Logic for manual payment from wallet if possible, or just marking as paid (Cash/POS)
            // For now, let's assume this is "Confirm Payment" after receiving cash
            
            $invoice->update(['status' => 'paid']);
            
            // Log as financial income if it wasn't already logged
            \App\Models\FinancialRecord::create([
                'patient_id' => $patient->id,
                'payment_channel' => 'cash', // Default for manual confirmation
                'record_type' => 'income',
                'amount' => $invoice->total_amount,
                'reference' => $invoice->invoice_number,
                'description' => 'Manual payment for Invoice #' . $invoice->invoice_number,
                'recorded_by' => auth()->user()->name,
                'recorded_at' => now(),
            ]);
        });

        return redirect()->route('invoices.show', $invoice)->with('status', 'Invoice marked as paid.');
    }
}
