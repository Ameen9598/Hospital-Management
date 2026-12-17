<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Doctor;
use App\Models\Patient;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class DashboardOverview extends Component
{
    public string $selectedDoctorId = '';

    public function updateStatus(int $appointmentId, string $status): void
    {
        if (! in_array($status, ['Waiting', 'In Consultation', 'Completed', 'Cancelled'], true)) {
            return;
        }

        $appointment = Appointment::findOrFail($appointmentId);
        $appointment->update(['status' => $status]);

        session()->flash('status_message', "Token {$appointment->formatted_token} updated to {$status}.");
    }

    public function render()
    {
        $today = now()->toDateString();

        $todayAppointmentsCount = Appointment::whereDate('appointment_date', $today)->count();
        $waitingCount = Appointment::whereDate('appointment_date', $today)
            ->where('status', 'Waiting')
            ->count();
        $todayRevenue = Bill::whereDate('billed_at', $today)
            ->where('payment_status', 'Paid')
            ->sum('total_amount');
        $totalPatients = Patient::count();

        $doctors = Doctor::where('is_active', true)
            ->with(['appointments' => function ($query) use ($today) {
                $query->whereDate('appointment_date', $today)
                    ->where('status', 'In Consultation')
                    ->with('patient')
                    ->orderBy('token_number');
            }])
            ->get();

        $queueQuery = Appointment::with(['patient', 'doctor', 'prescription', 'bill'])
            ->whereDate('appointment_date', $today)
            ->orderByRaw("CASE status WHEN 'In Consultation' THEN 1 WHEN 'Waiting' THEN 2 WHEN 'Completed' THEN 3 ELSE 4 END")
            ->orderBy('token_number');

        if ($this->selectedDoctorId !== '') {
            $queueQuery->where('doctor_id', (int) $this->selectedDoctorId);
        }

        $liveQueue = $queueQuery->get();

        return view('livewire.dashboard-overview', [
            'todayAppointmentsCount' => $todayAppointmentsCount,
            'waitingCount' => $waitingCount,
            'todayRevenue' => $todayRevenue,
            'totalPatients' => $totalPatients,
            'doctors' => $doctors,
            'liveQueue' => $liveQueue,
        ])->layoutData([
            'title' => 'Dashboard Overview',
            'header' => 'Dashboard Overview',
        ]);
    }
}
