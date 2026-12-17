@extends('layouts.print')

@section('content')
<div class="max-w-3xl mx-auto my-6 bg-white border border-slate-200 shadow-sm p-8 print-container">
    <!-- Top Action Bar (Hidden in Print) -->
    <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-200 no-print">
        <a href="{{ route('consultations', ['appointment' => $prescription->appointment_id]) }}"
           class="text-xs font-semibold text-slate-600 hover:text-slate-900">
            ← Back to Consultation
        </a>
        <button onclick="window.print()"
                class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold shadow-sm">
            Print A4 Prescription
        </button>
    </div>

    <!-- Clinic Letterhead -->
    <div class="flex items-start justify-between border-b-2 border-teal-600 pb-4 mb-5">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center shrink-0 mt-0.5">
                <x-medical-logo class="w-6 h-6" />
            </div>
            <div>
                <h1 class="text-2xl font-bold text-teal-700 tracking-tight">Health Care Center</h1>
                <p class="text-xs text-slate-600 mt-0.5">2nd Avenue, Anna Nagar West, Chennai, Tamil Nadu – 600040</p>
                <p class="text-xs text-slate-600">Ph: +91 44 2615 4800 · Email: care@healthcarecenter.in</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-sm font-bold text-slate-900">{{ $prescription->doctor->name }}</p>
            <p class="text-xs text-slate-600">{{ $prescription->doctor->qualification }}</p>
            <p class="text-xs text-teal-700 font-medium">{{ $prescription->doctor->specialization }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Reg. No: {{ $prescription->doctor->registration_no }}</p>
        </div>
    </div>

    <!-- Patient & Token Info -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 border border-slate-200 rounded-xl p-3.5 mb-5 text-xs">
        <div>
            <p class="text-slate-500">Patient Name</p>
            <p class="font-bold text-slate-900">{{ $prescription->patient->name }}</p>
        </div>
        <div>
            <p class="text-slate-500">Patient ID / Token</p>
            <p class="font-semibold text-slate-900">{{ $prescription->patient->patient_code }} · {{ $prescription->appointment->formatted_token }}</p>
        </div>
        <div>
            <p class="text-slate-500">Age / Gender / Blood</p>
            <p class="font-semibold text-slate-900">{{ $prescription->patient->age }}Y / {{ $prescription->patient->gender }} / {{ $prescription->patient->blood_group }}</p>
        </div>
        <div>
            <p class="text-slate-500">Date</p>
            <p class="font-semibold text-slate-900">{{ $prescription->created_at->format('d M Y, h:i A') }}</p>
        </div>
    </div>

    <!-- Vitals -->
    @if ($prescription->vitals)
        <div class="flex flex-wrap gap-4 text-xs text-slate-700 mb-5 pb-3 border-b border-slate-200">
            <span><strong>BP:</strong> {{ $prescription->vitals['bp'] ?? 'N/A' }}</span>
            <span><strong>Temp:</strong> {{ $prescription->vitals['temp'] ?? 'N/A' }}</span>
            <span><strong>Pulse:</strong> {{ $prescription->vitals['pulse'] ?? 'N/A' }}</span>
            <span><strong>Weight:</strong> {{ $prescription->vitals['weight'] ?? 'N/A' }}</span>
        </div>
    @endif

    <!-- Symptoms & Diagnosis -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 text-xs">
        <div>
            <p class="font-bold uppercase tracking-wider text-slate-500 mb-1">Presenting Symptoms</p>
            <p class="text-slate-800 leading-relaxed">{{ $prescription->symptoms }}</p>
        </div>
        <div>
            <p class="font-bold uppercase tracking-wider text-slate-500 mb-1">Clinical Diagnosis</p>
            <p class="text-slate-900 font-semibold leading-relaxed">{{ $prescription->diagnosis }}</p>
        </div>
    </div>

    <!-- Rx Table -->
    <div class="mb-6">
        <p class="text-lg font-serif font-bold text-teal-700 mb-2">℞</p>
        <table class="w-full border-collapse border border-slate-300 text-xs">
            <thead>
                <tr class="bg-slate-100 text-slate-700">
                    <th class="border border-slate-300 px-3 py-2 text-left w-8">#</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Medicine Name</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Dosage</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Timing</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Duration</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Instructions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($prescription->items as $idx => $item)
                    <tr>
                        <td class="border border-slate-300 px-3 py-2 text-slate-600">{{ $idx + 1 }}</td>
                        <td class="border border-slate-300 px-3 py-2 font-semibold text-slate-900">{{ $item->medicine_name }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center font-mono">{{ $item->dosage }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center">{{ $item->timing }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center">{{ $item->duration }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-slate-600">{{ $item->instructions ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Advice & Follow-up -->
    <div class="space-y-2 text-xs text-slate-700 mb-12">
        @if ($prescription->advice)
            <p><strong>Advice:</strong> {{ $prescription->advice }}</p>
        @endif
        @if ($prescription->follow_up_date)
            <p><strong>Next Follow-up Visit:</strong> {{ $prescription->follow_up_date->format('d M Y') }}</p>
        @endif
    </div>

    <!-- Signature Footer -->
    <div class="flex items-end justify-between pt-6 border-t border-slate-200 text-xs">
        <p class="text-slate-400">Generated by Health Care Center HMS · Digital e-Prescription</p>
        <div class="text-right">
            <div class="h-10"></div>
            <p class="font-bold text-slate-900">{{ $prescription->doctor->name }}</p>
            <p class="text-slate-500">{{ $prescription->doctor->registration_no }}</p>
        </div>
    </div>
</div>
@endsection
