<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class AppointmentManager extends Component
{
    // Quick Patient Registration fields
    public bool $showPatientModal = false;
    public string $patientName = '';
    public string $patientPhone = '';
    public ?int $patientAge = null;
    public string $patientGender = 'Male';
    public string $patientBloodGroup = 'O+';
    public string $patientAddress = '';

    // Appointment Booking fields
    public string $selectedPatientId = '';
    public string $selectedDoctorId = '';
    public string $appointmentDate = '';
    public string $slotTime = '10:30 AM';
    public string $visitType = 'New';
    public string $notes = '';

    // Filters
    public string $filterDate = '';
    public string $filterDoctorId = '';
    public string $filterStatus = '';
    public string $search = '';

    public function mount(): void
    {
        $today = now()->toDateString();
        $this->appointmentDate = $today;
        $this->filterDate = $today;

        $firstDoctor = Doctor::where('is_active', true)->first();
        if ($firstDoctor) {
            $this->selectedDoctorId = (string) $firstDoctor->id;
        }
    }

    public function openPatientModal(): void
    {
        $this->resetValidation();
        $this->showPatientModal = true;
    }

    public function closePatientModal(): void
    {
        $this->showPatientModal = false;
    }

    public function registerPatient(): void
    {
        $validated = $this->validate([
            'patientName' => ['required', 'string', 'min:2', 'max:120'],
            'patientPhone' => ['required', 'string', 'regex:/^[0-9]{10,15}$/'],
            'patientAge' => ['required', 'integer', 'min:0', 'max:120'],
            'patientGender' => ['required', 'in:Male,Female,Other'],
            'patientBloodGroup' => ['required', 'in:A+,A-,B+,B-,O+,O-,AB+,AB-'],
            'patientAddress' => ['nullable', 'string', 'max:255'],
        ]);

        $patient = Patient::create([
            'patient_code' => Patient::generatePatientCode(),
            'name' => $validated['patientName'],
            'phone' => $validated['patientPhone'],
            'age' => $validated['patientAge'],
            'gender' => $validated['patientGender'],
            'blood_group' => $validated['patientBloodGroup'],
            'address' => $validated['patientAddress'] ?: null,
        ]);

        $this->selectedPatientId = (string) $patient->id;
        $this->reset(['patientName', 'patientPhone', 'patientAge', 'patientAddress']);
        $this->patientGender = 'Male';
        $this->patientBloodGroup = 'O+';
        $this->showPatientModal = false;

        session()->flash('success', "Patient {$patient->name} ({$patient->patient_code}) registered and selected for booking.");
    }

    public function bookAppointment(): void
    {
        $validated = $this->validate([
            'selectedPatientId' => ['required', 'exists:patients,id'],
            'selectedDoctorId' => ['required', 'exists:doctors,id'],
            'appointmentDate' => ['required', 'date'],
            'slotTime' => ['required', 'string', 'max:30'],
            'visitType' => ['required', 'in:New,Follow-up'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $appointment = DB::transaction(function () use ($validated) {
            $nextToken = Appointment::nextTokenForDate($validated['appointmentDate']);

            return Appointment::create([
                'patient_id' => (int) $validated['selectedPatientId'],
                'doctor_id' => (int) $validated['selectedDoctorId'],
                'appointment_date' => $validated['appointmentDate'],
                'slot_time' => $validated['slotTime'],
                'token_number' => $nextToken,
                'status' => 'Waiting',
                'visit_type' => $validated['visitType'],
                'notes' => $validated['notes'] ?: null,
            ]);
        });

        $this->filterDate = $validated['appointmentDate'];
        $this->notes = '';

        session()->flash('success', "Appointment booked! Auto-generated Token: {$appointment->formatted_token}");
    }

    public function updateStatus(int $appointmentId, string $status): void
    {
        if (! in_array($status, ['Waiting', 'In Consultation', 'Completed', 'Cancelled'], true)) {
            return;
        }

        $appointment = Appointment::findOrFail($appointmentId);
        $appointment->update(['status' => $status]);

        session()->flash('success', "Token {$appointment->formatted_token} marked as {$status}.");
    }

    public function render()
    {
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        $patients = Patient::orderByDesc('id')->get();

        $selectedDoctor = $this->selectedDoctorId
            ? $doctors->firstWhere('id', (int) $this->selectedDoctorId)
            : $doctors->first();

        $slots = $selectedDoctor?->available_slots ?? [
            '09:30 AM', '10:00 AM', '10:30 AM', '11:00 AM',
            '11:30 AM', '12:00 PM', '05:00 PM', '05:30 PM', '06:00 PM',
        ];

        $query = Appointment::with(['patient', 'doctor', 'prescription', 'bill'])
            ->when($this->filterDate !== '', fn ($q) => $q->whereDate('appointment_date', $this->filterDate))
            ->when($this->filterDoctorId !== '', fn ($q) => $q->where('doctor_id', (int) $this->filterDoctorId))
            ->when($this->filterStatus !== '', fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->search !== '', function ($q) {
                $term = '%' . trim($this->search) . '%';
                $q->whereHas('patient', function ($pq) use ($term) {
                    $pq->where('name', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('patient_code', 'like', $term);
                });
            })
            ->orderBy('token_number');

        return view('livewire.appointment-manager', [
            'doctors' => $doctors,
            'patients' => $patients,
            'slots' => $slots,
            'appointments' => $query->get(),
        ])->layoutData([
            'title' => 'Appointments & Token System',
            'header' => 'Appointments & Token Queue',
        ]);
    }
}
