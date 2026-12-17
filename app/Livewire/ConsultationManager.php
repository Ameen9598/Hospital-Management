<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ConsultationManager extends Component
{
    public ?int $selectedAppointmentId = null;
    public string $filterDoctorId = '';

    // Vitals & Clinical notes
    public string $bp = '';
    public string $temp = '';
    public string $pulse = '';
    public string $weight = '';
    public string $symptoms = '';
    public string $diagnosis = '';
    public string $advice = '';
    public string $followUpDate = '';

    /** @var array<int, array<string, string>> */
    public array $medicines = [];

    public ?int $savedPrescriptionId = null;

    public function mount(): void
    {
        $requestedId = request()->query('appointment');
        if ($requestedId) {
            $this->selectAppointment((int) $requestedId);
            return;
        }

        $firstActive = Appointment::whereDate('appointment_date', now()->toDateString())
            ->whereIn('status', ['In Consultation', 'Waiting'])
            ->orderByRaw("CASE status WHEN 'In Consultation' THEN 1 WHEN 'Waiting' THEN 2 ELSE 3 END")
            ->orderBy('token_number')
            ->first();

        if ($firstActive) {
            $this->selectAppointment($firstActive->id);
        } else {
            $this->resetMedicineRows();
        }
    }

    public function selectAppointment(int $appointmentId): void
    {
        $appointment = Appointment::with(['patient', 'doctor', 'prescription.items'])->findOrFail($appointmentId);
        $this->selectedAppointmentId = $appointment->id;

        if ($appointment->status === 'Waiting') {
            $appointment->update(['status' => 'In Consultation']);
        }

        if ($appointment->prescription) {
            $rx = $appointment->prescription;
            $this->savedPrescriptionId = $rx->id;
            $this->symptoms = $rx->symptoms;
            $this->diagnosis = $rx->diagnosis;
            $this->advice = $rx->advice ?? '';
            $this->followUpDate = $rx->follow_up_date ? $rx->follow_up_date->format('Y-m-d') : '';
            $this->bp = $rx->vitals['bp'] ?? '';
            $this->temp = $rx->vitals['temp'] ?? '';
            $this->pulse = $rx->vitals['pulse'] ?? '';
            $this->weight = $rx->vitals['weight'] ?? '';

            $this->medicines = $rx->items->map(fn ($item) => [
                'medicine_name' => $item->medicine_name,
                'dosage' => $item->dosage,
                'timing' => $item->timing,
                'duration' => $item->duration,
                'instructions' => $item->instructions ?? '',
            ])->toArray();

            if (empty($this->medicines)) {
                $this->resetMedicineRows();
            }
        } else {
            $this->savedPrescriptionId = null;
            $this->symptoms = $appointment->notes ?? '';
            $this->diagnosis = '';
            $this->advice = '';
            $this->followUpDate = now()->addDays(5)->toDateString();
            $this->bp = '120/80 mmHg';
            $this->temp = '98.6 °F';
            $this->pulse = '78 bpm';
            $this->weight = '';
            $this->resetMedicineRows();
        }
    }

    public function addMedicineRow(): void
    {
        $this->medicines[] = [
            'medicine_name' => '',
            'dosage' => '1-0-1',
            'timing' => 'After Food',
            'duration' => '5 Days',
            'instructions' => '',
        ];
    }

    public function removeMedicineRow(int $index): void
    {
        if (count($this->medicines) <= 1) {
            return;
        }
        unset($this->medicines[$index]);
        $this->medicines = array_values($this->medicines);
    }

    public function savePrescription(): void
    {
        if (! $this->selectedAppointmentId) {
            return;
        }

        $validated = $this->validate([
            'symptoms' => ['required', 'string', 'min:3', 'max:2000'],
            'diagnosis' => ['required', 'string', 'min:2', 'max:1000'],
            'advice' => ['nullable', 'string', 'max:1000'],
            'followUpDate' => ['nullable', 'date'],
            'medicines' => ['required', 'array', 'min:1'],
            'medicines.*.medicine_name' => ['required', 'string', 'max:200'],
            'medicines.*.dosage' => ['required', 'string', 'max:40'],
            'medicines.*.timing' => ['required', 'string', 'max:60'],
            'medicines.*.duration' => ['required', 'string', 'max:40'],
            'medicines.*.instructions' => ['nullable', 'string', 'max:200'],
        ]);

        $appointment = Appointment::findOrFail($this->selectedAppointmentId);

        $prescription = DB::transaction(function () use ($appointment, $validated) {
            $rx = Prescription::updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'patient_id' => $appointment->patient_id,
                    'doctor_id' => $appointment->doctor_id,
                    'symptoms' => $validated['symptoms'],
                    'diagnosis' => $validated['diagnosis'],
                    'vitals' => [
                        'bp' => $this->bp ?: 'N/A',
                        'temp' => $this->temp ?: 'N/A',
                        'pulse' => $this->pulse ?: 'N/A',
                        'weight' => $this->weight ?: 'N/A',
                    ],
                    'advice' => $validated['advice'] ?: null,
                    'follow_up_date' => $validated['followUpDate'] ?: null,
                ]
            );

            $rx->items()->delete();
            foreach ($validated['medicines'] as $med) {
                PrescriptionItem::create([
                    'prescription_id' => $rx->id,
                    'medicine_name' => $med['medicine_name'],
                    'dosage' => $med['dosage'],
                    'timing' => $med['timing'],
                    'duration' => $med['duration'],
                    'instructions' => $med['instructions'] ?: null,
                ]);
            }

            $appointment->update(['status' => 'Completed']);

            return $rx;
        });

        $this->savedPrescriptionId = $prescription->id;
        session()->flash('success', "Prescription saved & Token {$appointment->formatted_token} marked Completed.");
    }

    private function resetMedicineRows(): void
    {
        $this->medicines = [
            [
                'medicine_name' => '',
                'dosage' => '1-0-1',
                'timing' => 'After Food',
                'duration' => '5 Days',
                'instructions' => '',
            ],
        ];
    }

    public function render()
    {
        $today = now()->toDateString();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();

        $queue = Appointment::with(['patient', 'doctor', 'prescription'])
            ->whereDate('appointment_date', $today)
            ->where('status', '!=', 'Cancelled')
            ->when($this->filterDoctorId !== '', fn ($q) => $q->where('doctor_id', (int) $this->filterDoctorId))
            ->orderByRaw("CASE status WHEN 'In Consultation' THEN 1 WHEN 'Waiting' THEN 2 ELSE 3 END")
            ->orderBy('token_number')
            ->get();

        $selectedAppointment = $this->selectedAppointmentId
            ? Appointment::with(['patient', 'doctor', 'prescription.items'])->find($this->selectedAppointmentId)
            : null;

        return view('livewire.consultation-manager', [
            'doctors' => $doctors,
            'queue' => $queue,
            'selectedAppointment' => $selectedAppointment,
        ])->layoutData([
            'title' => 'Doctor Consultation & Digital Prescription',
            'header' => 'Doctor Consultation & e-Prescription',
        ]);
    }
}
