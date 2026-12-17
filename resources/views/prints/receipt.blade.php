@extends('layouts.print')

@section('content')
@php
    $containerWidth = match($format) {
        '58mm' => 'max-w-[240px] text-[11px] p-3',
        '80mm' => 'max-w-[320px] text-xs p-4',
        default => 'max-w-2xl text-sm p-8',
    };
@endphp

<div class="my-6 mx-auto bg-white border border-slate-200 shadow-sm {{ $containerWidth }} print-container">
    <!-- Print Controls -->
    <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-200 no-print">
        <a href="{{ route('billing') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">← Back</a>
        <div class="flex items-center gap-1.5">
            <a href="{{ route('bills.print', ['bill' => $bill->id, 'format' => '58mm']) }}"
               class="px-2 py-1 rounded text-[11px] font-medium border {{ $format === '58mm' ? 'bg-teal-600 text-white border-teal-600' : 'border-slate-300 text-slate-600' }}">58mm</a>
            <a href="{{ route('bills.print', ['bill' => $bill->id, 'format' => '80mm']) }}"
               class="px-2 py-1 rounded text-[11px] font-medium border {{ $format === '80mm' ? 'bg-teal-600 text-white border-teal-600' : 'border-slate-300 text-slate-600' }}">80mm</a>
            <a href="{{ route('bills.print', ['bill' => $bill->id, 'format' => 'a4']) }}"
               class="px-2 py-1 rounded text-[11px] font-medium border {{ $format === 'a4' ? 'bg-teal-600 text-white border-teal-600' : 'border-slate-300 text-slate-600' }}">A4</a>
            <button onclick="window.print()"
                    class="px-3 py-1 rounded bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold">
                Print
            </button>
        </div>
    </div>

    <!-- Clinic Header -->
    <div class="text-center border-b border-dashed border-slate-300 pb-3 mb-3">
        <div class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-teal-600 text-white mb-1.5">
            <x-medical-logo class="w-5 h-5" />
        </div>
        <h1 class="font-bold text-slate-900 {{ $format === 'a4' ? 'text-xl' : 'text-sm' }}">Health Care Center</h1>
        <p class="text-slate-600">Anna Nagar West, Chennai - 600040</p>
        <p class="text-slate-600">Ph: +91 44 2615 4800</p>
    </div>

    <!-- Bill Metadata -->
    <div class="space-y-1 border-b border-dashed border-slate-300 pb-3 mb-3">
        <div class="flex justify-between">
            <span class="text-slate-500">Bill No:</span>
            <span class="font-semibold text-slate-900">{{ $bill->bill_number }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Date:</span>
            <span>{{ $bill->billed_at->format('d/m/Y h:i A') }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">Patient:</span>
            <span class="font-semibold">{{ $bill->patient->name }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-slate-500">ID / Mode:</span>
            <span>{{ $bill->patient->patient_code }} · {{ $bill->payment_mode }}</span>
        </div>
    </div>

    <!-- Line Items -->
    <table class="w-full mb-3">
        <thead>
            <tr class="border-b border-slate-300 text-left text-slate-600">
                <th class="py-1">Item</th>
                <th class="py-1 text-center">Qty</th>
                <th class="py-1 text-right">Amt</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($bill->items as $item)
                <tr>
                    <td class="py-1.5 pr-2">{{ $item->description }}</td>
                    <td class="py-1.5 text-center">{{ $item->quantity }}</td>
                    <td class="py-1.5 text-right font-medium">₹{{ number_format((float) $item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Totals -->
    <div class="border-t border-dashed border-slate-300 pt-2.5 space-y-1">
        @if ($bill->discount > 0)
            <div class="flex justify-between text-slate-600">
                <span>Discount</span>
                <span>- ₹{{ number_format((float) $bill->discount, 2) }}</span>
            </div>
        @endif
        <div class="flex justify-between font-bold text-slate-900 {{ $format === 'a4' ? 'text-base' : 'text-sm' }}">
            <span>TOTAL PAID</span>
            <span>₹{{ number_format((float) $bill->total_amount, 2) }}</span>
        </div>
    </div>

    <div class="mt-4 pt-3 border-t border-dashed border-slate-300 text-center text-slate-500">
        <p>Thank you for visiting Health Care Center.</p>
        <p>Get well soon!</p>
    </div>
</div>
@endsection
