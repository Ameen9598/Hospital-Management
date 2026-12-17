<div class="space-y-6">
    @if (session()->has('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex flex-wrap items-center justify-between gap-2">
            <span>{{ session('success') }}</span>
            @if ($lastBillId)
                <div class="flex items-center gap-2">
                    <a href="{{ route('bills.print', ['bill' => $lastBillId, 'format' => '80mm']) }}" target="_blank"
                       class="px-3 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">
                        Print 80mm Thermal
                    </a>
                    <a href="{{ route('bills.print', ['bill' => $lastBillId, 'format' => 'a4']) }}" target="_blank"
                       class="px-3 py-1 rounded-lg bg-white border border-emerald-300 text-emerald-800 text-xs font-semibold">
                        Print A4 Invoice
                    </a>
                </div>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Panel: Generate Itemized Bill -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit">
            <h2 class="text-base font-semibold text-slate-900">Generate Itemized Bill</h2>
            <p class="text-xs text-slate-500 mb-5">Consultation Fee + Medicine / Lab Charges</p>

            <form wire:submit="createBill" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Link Today's Token (Optional)</label>
                    <select wire:model.live="selectedAppointmentId"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-teal-500 outline-none">
                        <option value="">-- Walk-in / Direct Billing --</option>
                        @foreach ($todayAppointments as $appt)
                            <option value="{{ $appt->id }}">
                                {{ $appt->formatted_token }} — {{ $appt->patient->name }} ({{ $appt->doctor->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Patient *</label>
                    <select wire:model="selectedPatientId"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-teal-500 outline-none">
                        <option value="">-- Select Patient --</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->patient_code }})</option>
                        @endforeach
                    </select>
                    @error('selectedPatientId') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Consultation Fee (₹)</label>
                        <input type="number" step="0.01" wire:model.live="consultationFee"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Discount (₹)</label>
                        <input type="number" step="0.01" wire:model.live="discount"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none">
                    </div>
                </div>

                <!-- Medicine & Other Line Items -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-semibold text-slate-700">Medicine & Lab Charges</label>
                        <button type="button" wire:click="addLineItem"
                                class="text-xs font-semibold text-teal-700 hover:text-teal-800">
                            + Add Item
                        </button>
                    </div>
                    <div class="space-y-2">
                        @foreach ($lineItems as $index => $item)
                            <div class="grid grid-cols-12 gap-1.5 items-center bg-slate-50 p-2 rounded-xl border border-slate-200">
                                <input type="text" wire:model="lineItems.{{ $index }}.description" placeholder="Item description"
                                       class="col-span-5 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs outline-none">
                                <select wire:model.live="lineItems.{{ $index }}.category"
                                        class="col-span-3 rounded-lg border border-slate-300 bg-white px-1.5 py-1 text-xs outline-none">
                                    <option value="Medicine">Medicine</option>
                                    <option value="Lab/Other">Lab/Other</option>
                                </select>
                                <input type="number" min="1" wire:model.live="lineItems.{{ $index }}.quantity"
                                       class="col-span-1 rounded-lg border border-slate-300 bg-white px-1.5 py-1 text-xs text-center outline-none">
                                <input type="number" step="0.01" min="0" wire:model.live="lineItems.{{ $index }}.unit_price" placeholder="₹"
                                       class="col-span-2 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs outline-none">
                                <button type="button" wire:click="removeLineItem({{ $index }})"
                                        class="col-span-1 text-rose-500 hover:text-rose-700 text-xs font-bold text-center">
                                    ×
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Payment Mode -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Payment Mode</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach (['UPI', 'Cash', 'Card'] as $mode)
                            <label class="flex items-center justify-center rounded-xl border py-2 text-xs font-semibold cursor-pointer transition {{ $paymentMode === $mode ? 'bg-teal-50 border-teal-500 text-teal-800' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                <input type="radio" wire:model.live="paymentMode" value="{{ $mode }}" class="sr-only">
                                {{ $mode }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Summary Box -->
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-1.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Consultation Fee</span>
                        <span>₹{{ number_format((float) $consultationFee, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Medicine Charges</span>
                        <span>₹{{ number_format($this->medicineCharges, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Lab / Other Charges</span>
                        <span>₹{{ number_format($this->otherCharges, 2) }}</span>
                    </div>
                    @if ($discount > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Discount</span>
                            <span>- ₹{{ number_format((float) $discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-sm font-bold text-slate-900 pt-2 border-t border-slate-200">
                        <span>Net Payable</span>
                        <span>₹{{ number_format($this->grandTotal, 2) }}</span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 text-sm shadow-sm transition">
                    Save & Generate Receipt
                </button>
            </form>
        </div>

        <!-- Right Panel: Recent Bills & Print Options -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-base font-semibold text-slate-900">Recent Bills & Receipts</h2>
                <p class="text-xs text-slate-500">Print-ready 58mm/80mm thermal or A4 receipts</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Invoice</th>
                            <th class="px-5 py-3 text-left">Patient</th>
                            <th class="px-5 py-3 text-left">Mode</th>
                            <th class="px-5 py-3 text-right">Amount</th>
                            <th class="px-5 py-3 text-right">Print</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($bills as $bill)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <p class="font-semibold text-slate-900 text-xs">{{ $bill->bill_number }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $bill->billed_at->format('d M, h:i A') }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-slate-900">{{ $bill->patient->name }}</p>
                                    <p class="text-[11px] text-slate-500">
                                        Consult: ₹{{ number_format((float) $bill->consultation_fee, 0) }} ·
                                        Med: ₹{{ number_format((float) $bill->medicine_charges, 0) }}
                                    </p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                        {{ $bill->payment_mode }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right font-bold text-slate-900">
                                    ₹{{ number_format((float) $bill->total_amount, 2) }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right space-x-1">
                                    <a href="{{ route('bills.print', ['bill' => $bill->id, 'format' => '58mm']) }}" target="_blank"
                                       class="inline-block px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-medium">
                                        58mm
                                    </a>
                                    <a href="{{ route('bills.print', ['bill' => $bill->id, 'format' => '80mm']) }}" target="_blank"
                                       class="inline-block px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-medium">
                                        80mm
                                    </a>
                                    <a href="{{ route('bills.print', ['bill' => $bill->id, 'format' => 'a4']) }}" target="_blank"
                                       class="inline-block px-2 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-[11px] font-medium">
                                        A4
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                    No bills generated yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
