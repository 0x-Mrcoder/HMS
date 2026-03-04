<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Traits\GeneratesInvoices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VisitController extends Controller
{
    use GeneratesInvoices;

    public function index(Request $request)
    {
        $status = $request->string('status')->toString();

        $visits = Visit::with(['patient', 'department'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('scheduled_at')
            ->paginate(10)
            ->withQueryString();

        return view('visits.index', compact('visits', 'status'));
    }

    public function show(Visit $visit)
    {
        $visit->load(['patient', 'department', 'service', 'prescriptions', 'labTests', 'nursingNotes']);

        return view('visits.show', compact('visit'));
    }

    public function updateStatus(Request $request, Visit $visit)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed,billed'],
        ]);

        $oldStatus = $visit->status;
        $newStatus = $data['status'];

        DB::transaction(function () use ($visit, $newStatus, $oldStatus) {
            $visit->update(['status' => $newStatus]);

            // If changing to 'billed' or 'completed' and not previously billed
            if (in_array($newStatus, ['billed', 'completed']) && $oldStatus !== 'billed' && $oldStatus !== 'completed') {
                $charge = $visit->amount_charged > 0 ? $visit->amount_charged : 0;
                
                if ($charge > 0) {
                    $this->createInvoice($visit->patient, [[
                        'description' => "Consultation Fee - " . ($visit->service->name ?? $visit->department->name ?? 'General'),
                        'quantity' => 1,
                        'unit_price' => $charge,
                    ]], 'paid', Auth::user()->name);

                    // Deduct from wallet
                    $wallet = $visit->patient->wallet;
                    if ($wallet && $wallet->balance >= $charge) {
                        $newBalance = $wallet->balance - $charge;
                        $wallet->update(['balance' => $newBalance]);

                        $wallet->transactions()->create([
                            'transaction_type' => 'deduction',
                            'payment_method' => 'transfer',
                            'amount' => $charge,
                            'balance_after' => $newBalance,
                            'service' => 'Consultation',
                            'description' => 'Automatic charge for visit #' . $visit->id,
                            'performed_by' => Auth::user()->name,
                            'transacted_at' => now(),
                        ]);
                    }
                }
            }
        });

        return redirect()->route('visits.show', $visit)->with('status', 'Visit status updated and billed if applicable.');
    }
}
