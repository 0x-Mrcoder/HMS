<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\NursingNote;
use App\Models\NursingActivity;
use App\Models\Ward;
use App\Models\Bed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NursingPortalController extends Controller
{
    public function dashboard()
    {
        $activeVisits = Visit::with(['patient', 'department'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderByDesc('scheduled_at')
            ->paginate(15);

        $stats = [
            'total_in_queue' => Visit::whereIn('status', ['pending', 'in_progress'])->count(),
            'occupied_beds' => Bed::where('status', 'occupied')->count(),
            'recent_notes' => NursingNote::count(),
            'pending_activities' => NursingActivity::where('status', 'pending')->count(),
        ];

        return view('nurse.dashboard', compact('activeVisits', 'stats'));
    }

    public function wardRound()
    {
        $wards = Ward::with(['beds.visit.patient'])->get();
        return view('nurse.ward-round', compact('wards'));
    }

    public function vitals()
    {
        $visits = Visit::with('patient')
            ->whereIn('status', ['pending', 'in_progress'])
            ->get();
            
        return view('nurse.vitals', compact('visits'));
    }

    public function storeVitals(Request $request)
    {
        $data = $request->validate([
            'visit_id' => ['required', 'exists:visits,id'],
            'temperature' => ['required', 'numeric'],
            'blood_pressure' => ['required', 'string'],
            'pulse_rate' => ['required', 'numeric'],
            'weight' => ['nullable', 'numeric'],
            'respiratory_rate' => ['nullable', 'numeric'],
            'spo2' => ['nullable', 'numeric'],
        ]);

        $visit = Visit::findOrFail($data['visit_id']);
        
        // Update vitals on visit for quick access
        $visit->update([
            'vitals' => [
                'temperature' => $data['temperature'],
                'blood_pressure' => $data['blood_pressure'],
                'pulse_rate' => $data['pulse_rate'],
                'weight' => $data['weight'] ?? null,
                'respiratory_rate' => $data['respiratory_rate'] ?? null,
                'spo2' => $data['spo2'] ?? null,
                'recorded_at' => now()->toDateTimeString(),
            ]
        ]);

        // Also record as a nursing note
        NursingNote::create([
            'visit_id' => $visit->id,
            'nurse_id' => Auth::id(),
            'nurse_name' => Auth::user()->name,
            'type' => 'vitals',
            'note' => "Vitals captured: Temp: {$data['temperature']}°C, BP: {$data['blood_pressure']}, PR: {$data['pulse_rate']}bpm",
            'recorded_at' => now(),
        ]);

        return redirect()->route('nurse.portal.dashboard')->with('status', 'Vitals captured successfully.');
    }

    /**
     * Store a new nursing activity (e.g. Medication, IV Drip, Dressing).
     */
    public function storeActivity(Request $request)
    {
        $data = $request->validate([
            'visit_id'      => ['required', 'exists:visits,id'],
            'activity_name' => ['required', 'string', 'max:255'],
            'instructions'  => ['nullable', 'string'],
        ]);

        $visit = Visit::with('patient.wallet')->findOrFail($data['visit_id']);
        
        $fee = 1500.00; // Determine fee, e.g. from a Service table
        $wallet = $visit->patient->wallet;

        if ($fee > 0) {
            if (!$wallet || $wallet->balance < $fee) {
                return back()->with('error', 'Insufficient wallet balance for this nursing procedure. Required: ₦' . number_format($fee, 2));
            }
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($visit, $data, $fee, $wallet) {
            NursingActivity::create([
                'visit_id'      => $visit->id,
                'patient_id'    => $visit->patient_id,
                'nurse_id'      => Auth::id(),
                'activity_name' => $data['activity_name'],
                'instructions'  => $data['instructions'] ?? null,
                'status'        => 'pending',
                'recorded_at'   => now(),
            ]);

            if ($fee > 0 && $wallet) {
                $wallet->refresh();
                $newBalance = $wallet->balance - $fee;
                $wallet->update(['balance' => $newBalance]);

                $wallet->transactions()->create([
                    'transaction_type' => 'deduction',
                    'payment_method' => 'transfer', // Assuming internal transfer
                    'amount' => $fee,
                    'balance_after' => $newBalance,
                    'service' => 'Nursing - ' . $data['activity_name'],
                    'description' => 'Nursing procedure fee deducted.',
                    'performed_by' => Auth::user()->name,
                    'transacted_at' => now(),
                ]);
            }
        });

        return back()->with('status', "Activity '{$data['activity_name']}' logged successfully, and wallet deducted.");
    }

    /**
     * Mark a nursing activity as completed.
     */
    public function completeActivity(Request $request, NursingActivity $activity)
    {
        $activity->update([
            'status'       => 'completed',
            'nurse_id'     => Auth::id(),
            'completed_at' => now(),
        ]);

        return back()->with('status', "Activity '{$activity->activity_name}' marked as completed.");
    }

    /**
     * Store nurse escalation alert to doctor.
     */
    public function storeEscalation(Request $request)
    {
        $data = $request->validate([
            'visit_id' => ['required', 'exists:visits,id'],
            'reason'   => ['required', 'string', 'max:500'],
        ]);

        $visit = Visit::findOrFail($data['visit_id']);

        if ($visit->doctor_id) {
            \App\Models\HmsNotification::create([
                'user_id'         => $visit->doctor_id,
                'type'            => 'nurse_escalation',
                'title'           => 'Nurse Escalation - High Priority',
                'body'            => "Patient {$visit->patient->full_name} has been escalated by nurse. Reason: {$data['reason']}",
                'link'            => route('doctor.portal.visits.show', $visit->id),
                'is_urgent'       => true,
                'notifiable_type' => Visit::class,
                'notifiable_id'   => $visit->id,
            ]);
        }

        return back()->with('status', 'Escalation alert sent to the assigned doctor successfully.');
    }
}
