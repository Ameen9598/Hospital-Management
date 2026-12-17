<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class BillingManager extends Component
{
    public string $selectedAppointmentId = '';
    public string $selectedPatientId = '';
    public string $paymentMode = 'UPI';
    public float $consultationFee = 500.00;
    public float $discount = 0.00;

    /** @var array<int, array<string, mixed>> */
    public array $lineItems = [];

    public ?int $lastBillId = null;

    public function mount(): void
    {
        $this->resetLineItems();

        $requestedAppt = request()->query('appointment');
        if ($requestedAppt) {
            $this->selectedAppointmentId = (string) $requestedAppt;
            $this->updatedSelectedAppointmentId($this->selectedAppointmentId);
        }
    }

    public function updatedSelectedAppointmentId(string $value): void
    {
        if ($value === '') {
            return;
        }

        $appointment = Appointment::with(['patient', 'doctor'])->find((int) $value);
        if (! $appointment) {
            return;
        }

        $this->selectedPatientId = (string) $appointment->patient_id;
        $this->consultationFee = (float) $appointment->doctor->consultation_fee;
    }

    public function addLineItem(): void
    {
        $this->lineItems[] = [
            'description' => '',
            'category' => 'Medicine',
            'quantity' => 1,
            'unit_price' => 0,
        ];
    }

    public function removeLineItem(int $index): void
    {
        unset($this->lineItems[$index]);
        $this->lineItems = array_values($this->lineItems);
    }

    public function getMedicineChargesProperty(): float
    {
        return collect($this->lineItems)
            ->where('category', 'Medicine')
            ->sum(fn ($item) => ((int) ($item['quantity'] ?? 1)) * ((float) ($item['unit_price'] ?? 0)));
    }

    public function getOtherChargesProperty(): float
    {
        return collect($this->lineItems)
            ->where('category', 'Lab/Other')
            ->sum(fn ($item) => ((int) ($item['quantity'] ?? 1)) * ((float) ($item['unit_price'] ?? 0)));
    }

    public function getGrandTotalProperty(): float
    {
        $subtotal = $this->consultationFee + $this->medicineCharges + $this->otherCharges;

        return max(0, $subtotal - $this->discount);
    }

    public function createBill(): void
    {
        $validated = $this->validate([
            'selectedPatientId' => ['required', 'exists:patients,id'],
            'selectedAppointmentId' => ['nullable', 'exists:appointments,id'],
            'consultationFee' => ['required', 'numeric', 'min:0', 'max:50000'],
            'discount' => ['required', 'numeric', 'min:0', 'max:50000'],
            'paymentMode' => ['required', 'in:Cash,UPI,Card'],
            'lineItems' => ['array'],
            'lineItems.*.description' => ['required_with:lineItems.*.unit_price', 'string', 'max:200'],
            'lineItems.*.category' => ['required', 'in:Medicine,Lab/Other'],
            'lineItems.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'lineItems.*.unit_price' => ['required', 'numeric', 'min:0', 'max:50000'],
        ]);

        $bill = DB::transaction(function () use ($validated) {
            $medicineCharges = $this->medicineCharges;
            $otherCharges = $this->otherCharges;
            $total = max(0, $validated['consultationFee'] + $medicineCharges + $otherCharges - $validated['discount']);

            $appointment = $validated['selectedAppointmentId']
                ? Appointment::with('doctor')->find((int) $validated['selectedAppointmentId'])
                : null;

            $bill = Bill::create([
                'bill_number' => Bill::generateBillNumber(),
                'appointment_id' => $appointment?->id,
                'patient_id' => (int) $validated['selectedPatientId'],
                'consultation_fee' => $validated['consultationFee'],
                'medicine_charges' => $medicineCharges,
                'other_charges' => $otherCharges,
                'discount' => $validated['discount'],
                'total_amount' => $total,
                'payment_mode' => $validated['paymentMode'],
                'payment_status' => 'Paid',
                'billed_at' => now(),
            ]);

            if ((float) $validated['consultationFee'] > 0) {
                $docLabel = $appointment?->doctor?->name
                    ? "Consultation — {$appointment->doctor->name}"
                    : 'Doctor Consultation Fee';

                BillItem::create([
                    'bill_id' => $bill->id,
                    'description' => $docLabel,
                    'category' => 'Consultation',
                    'quantity' => 1,
                    'unit_price' => $validated['consultationFee'],
                    'amount' => $validated['consultationFee'],
                ]);
            }

            foreach ($validated['lineItems'] ?? [] as $item) {
                if (trim((string) $item['description']) === '') {
                    continue;
                }
                $qty = (int) $item['quantity'];
                $price = (float) $item['unit_price'];

                BillItem::create([
                    'bill_id' => $bill->id,
                    'description' => $item['description'],
                    'category' => $item['category'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'amount' => $qty * $price,
                ]);
            }

            return $bill;
        });

        $this->lastBillId = $bill->id;
        $this->discount = 0.00;
        $this->resetLineItems();

        session()->flash('success', "Bill {$bill->bill_number} generated for ₹" . number_format((float) $bill->total_amount, 2) . " ({$bill->payment_mode}).");
    }

    private function resetLineItems(): void
    {
        $this->lineItems = [
            [
                'description' => 'OPD Pharmacy Medicines',
                'category' => 'Medicine',
                'quantity' => 1,
                'unit_price' => 180,
            ],
        ];
    }

    public function render()
    {
        $todayAppointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', now()->toDateString())
            ->orderBy('token_number')
            ->get();

        $patients = Patient::orderBy('name')->get();
        $bills = Bill::with(['patient', 'appointment.doctor', 'items'])
            ->orderByDesc('id')
            ->limit(25)
            ->get();

        return view('livewire.billing-manager', [
            'todayAppointments' => $todayAppointments,
            'patients' => $patients,
            'bills' => $bills,
        ])->layoutData([
            'title' => 'Quick Billing & Receipts',
            'header' => 'Quick Billing & Receipts',
        ]);
    }
}
