<?php

namespace Tests\Feature;

use App\Livewire\AppointmentManager;
use App\Livewire\BillingManager;
use App\Livewire\ConsultationManager;
use App\Livewire\DashboardOverview;
use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HmsCoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_seeded_tamil_nadu_demo_data_exists(): void
    {
        $this->assertEquals(3, Doctor::count());
        $this->assertEquals(10, Patient::count());
        $this->assertGreaterThanOrEqual(8, Appointment::whereDate('appointment_date', now()->toDateString())->count());
        $this->assertGreaterThanOrEqual(3, Bill::count());
    }

    public function test_guest_is_redirected_to_login_and_authenticated_user_sees_dashboard(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/logout')->assertRedirect('/');

        $user = User::where('email', 'admin@arogyacare.in')->firstOrFail();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Live Token & Queue Monitor', false);
    }

    public function test_quick_patient_registration_and_sequential_token_booking(): void
    {
        $user = User::where('email', 'reception@arogyacare.in')->firstOrFail();
        $doctor = Doctor::firstOrFail();
        $today = now()->toDateString();
        $expectedNextToken = Appointment::whereDate('appointment_date', $today)->max('token_number') + 1;

        Livewire::actingAs($user)
            ->test(AppointmentManager::class)
            ->set('patientName', 'Balamurugan Subash')
            ->set('patientPhone', '9840998877')
            ->set('patientAge', 36)
            ->set('patientGender', 'Male')
            ->set('patientBloodGroup', 'O+')
            ->call('registerPatient')
            ->assertHasNoErrors()
            ->set('selectedDoctorId', (string) $doctor->id)
            ->set('appointmentDate', $today)
            ->set('slotTime', '06:00 PM')
            ->call('bookAppointment')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('patients', [
            'name' => 'Balamurugan Subash',
            'phone' => '9840998877',
        ]);

        $this->assertDatabaseHas('appointments', [
            'doctor_id' => $doctor->id,
            'token_number' => $expectedNextToken,
            'status' => 'Waiting',
        ]);
    }

    public function test_doctor_consultation_saves_prescription_and_prints_a4(): void
    {
        $user = User::where('email', 'karthikeyan@arogyacare.in')->firstOrFail();
        $waitingAppt = Appointment::where('status', 'Waiting')->firstOrFail();

        Livewire::actingAs($user)
            ->test(ConsultationManager::class)
            ->call('selectAppointment', $waitingAppt->id)
            ->set('symptoms', 'Fever and dry cough for 2 days')
            ->set('diagnosis', 'Acute Bronchitis')
            ->set('medicines', [
                [
                    'medicine_name' => 'Tab. Dolo 650mg',
                    'dosage' => '1-0-1',
                    'timing' => 'After Food',
                    'duration' => '3 Days',
                    'instructions' => 'After meals',
                ],
            ])
            ->call('savePrescription')
            ->assertHasNoErrors();

        $prescription = Prescription::where('appointment_id', $waitingAppt->id)->firstOrFail();
        $this->assertEquals('Completed', $waitingAppt->fresh()->status);

        $this->actingAs($user)
            ->get(route('prescriptions.print', $prescription))
            ->assertOk()
            ->assertSee('Health Care Center')
            ->assertSee('Tab. Dolo 650mg');
    }

    public function test_quick_billing_generates_itemized_bill_and_thermal_receipt(): void
    {
        $user = User::where('email', 'admin@arogyacare.in')->firstOrFail();
        $patient = Patient::firstOrFail();

        Livewire::actingAs($user)
            ->test(BillingManager::class)
            ->set('selectedPatientId', (string) $patient->id)
            ->set('consultationFee', 500)
            ->set('paymentMode', 'UPI')
            ->set('lineItems', [
                [
                    'description' => 'OPD Pharmacy Medicines',
                    'category' => 'Medicine',
                    'quantity' => 1,
                    'unit_price' => 250,
                ],
            ])
            ->call('createBill')
            ->assertHasNoErrors();

        $bill = Bill::orderByDesc('id')->firstOrFail();
        $this->assertEquals(750.00, (float) $bill->total_amount);

        $this->actingAs($user)
            ->get(route('bills.print', ['bill' => $bill, 'format' => '80mm']))
            ->assertOk()
            ->assertSee($bill->bill_number)
            ->assertSee('750.00');
    }
}
