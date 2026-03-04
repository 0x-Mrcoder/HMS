<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Patient;
use App\Models\Visit;
use App\Models\Invoice;
use App\Models\Drug;
use App\Models\Prescription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $patient;
    protected $doctor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@hms.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->doctor = User::create([
            'name' => 'Dr. Jones',
            'email' => 'doctor@hms.com',
            'password' => bcrypt('password'),
            'role' => 'doctor',
        ]);

        $this->patient = Patient::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '08012345678',
            'card_number' => 'CARD-001',
            'gender' => 'male',
            'date_of_birth' => '1990-01-01',
            'hospital_id' => 'HMS-001',
        ]);

        $this->patient->wallet()->create([
            'balance' => 5000.00,
        ]);
    }

    /** @test */
    public function visit_completion_generates_invoice_and_deducts_wallet()
    {
        $visit = Visit::create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'status' => 'in_progress',
            'amount_charged' => 1500.00,
            'scheduled_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->patch(route('visits.status.update', $visit), [
                'status' => 'completed',
            ]);

        $response->assertRedirect();
        $this->patient->wallet->refresh();
        $this->assertEquals(3500.00, $this->patient->wallet->balance);

        $this->assertDatabaseHas('invoices', [
            'patient_id' => $this->patient->id,
            'total_amount' => 1500.00,
            'status' => 'paid',
        ]);

        $this->assertDatabaseHas('financial_records', [
            'patient_id' => $this->patient->id,
            'amount' => 1500.00,
            'record_type' => 'income',
        ]);
    }

    /** @test */
    public function pharmacy_dispensing_generates_invoice_and_deducts_wallet()
    {
        $pharmacyUser = User::create([
            'name' => 'Pharmacist',
            'email' => 'pharmacy@hms.com',
            'password' => bcrypt('password'),
            'role' => 'pharmacy',
        ]);

        $drug = Drug::create([
            'name' => 'Paracetamol',
            'price' => 200.00,
            'stock' => 100,
        ]);

        $visit = Visit::create([
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'status' => 'in_progress',
            'scheduled_at' => now(),
        ]);

        $prescription = Prescription::create([
            'visit_id' => $visit->id,
            'drug_name' => 'Paracetamol',
            'dosage' => '500mg',
            'frequency' => 'twice daily',
            'quantity' => 10,
            'unit_price' => 200.00,
            'total_cost' => 2000.00,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($pharmacyUser)
            ->post(route('pharmacy.portal.dispense', $prescription));

        $response->assertRedirect();
        $this->patient->wallet->refresh();
        $this->assertEquals(3000.00, $this->patient->wallet->balance);

        $this->assertDatabaseHas('invoices', [
            'patient_id' => $this->patient->id,
            'total_amount' => 2000.00,
            'status' => 'paid',
        ]);

        $this->assertDatabaseHas('drug_stock_logs', [
            'drug_id' => $drug->id,
            'quantity_change' => -10,
        ]);
    }
}
