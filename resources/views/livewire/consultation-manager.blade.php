<div class="space-y-6">
    @if (session()->has('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex flex-wrap items-center justify-between gap-2">
            <span>{{ session('success') }}</span>
            @if ($savedPrescriptionId)
                <a href="{{ route('prescriptions.print', $savedPrescriptionId) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold">
                    Print A4 Prescription
                </a>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Sidebar: Today's Consultation Queue -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden h-fit">
            <div class="p-4 border-b border-slate-200 space-y-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Today's OPD Queue</h2>
                    <p class="text-xs text-slate-500">Select a patient to start consultation</p>
                </div>
                <select wire:model.live="filterDoctorId"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-700 focus:border-teal-500 outline-none">
                    <option value="">All Doctors</option>
                    @foreach ($doctors as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="divide-y divide-slate-100 max-h-[540px] overflow-y-auto">
                @forelse ($queue as $item)
                    <button wire:click="selectAppointment({{ $item->id }})" type="button"
                            class="w-full text-left px-4 py-3.5 hover:bg-slate-50 transition flex items-center justify-between gap-3 {{ $selectedAppointmentId === $item->id ? 'bg-teal-50/70 border-l-4 border-l-teal-600' : '' }}">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs px-2 py-0.5 rounded bg-slate-100 text-slate-800">{{ $item->formatted_token }}</span>
                                <span class="text-xs font-semibold text-slate-900 truncate">{{ $item->patient->name }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 truncate">{{ $item->doctor->name }} · {{ $item->slot_time }}</p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-full text-[11px] font-medium border
                            {{ $item->status === 'In Consultation' ? 'bg-sky-50 text-sky-700 border-sky-200' : '' }}
                            {{ $item->status === 'Waiting' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                            {{ $item->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}">
                            {{ $item->status }}
                        </span>
                    </button>
                @empty
                    <div class="p-6 text-center text-xs text-slate-500">
                        No active OPD appointments today.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Workspace: Digital Prescription Form -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            @if ($selectedAppointment)
                <!-- Patient & Doctor Summary Banner -->
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-lg bg-teal-600 text-white font-bold text-xs">{{ $selectedAppointment->formatted_token }}</span>
                            <h3 class="text-base font-bold text-slate-900">{{ $selectedAppointment->patient->name }}</h3>
                            <span class="text-xs text-slate-500">({{ $selectedAppointment->patient->patient_code }})</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1">
                            {{ $selectedAppointment->patient->age }} yrs · {{ $selectedAppointment->patient->gender }} · Blood Group:
                            <span class="font-semibold text-rose-700">{{ $selectedAppointment->patient->blood_group }}</span> ·
                            {{ $selectedAppointment->doctor->name }} ({{ $selectedAppointment->doctor->room_no }})
                        </p>
                    </div>
                    @if ($savedPrescriptionId)
                        <a href="{{ route('prescriptions.print', $savedPrescriptionId) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-semibold shadow-sm transition shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                            </svg>
                            Print A4 Rx
                        </a>
                    @endif
                </div>

                <form wire:submit="savePrescription" class="space-y-5">
                    <!-- Vitals Strip -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">BP</label>
                            <input type="text" wire:model="bp" placeholder="120/80 mmHg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs focus:border-teal-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Temperature</label>
                            <input type="text" wire:model="temp" placeholder="98.6 °F"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs focus:border-teal-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pulse</label>
                            <input type="text" wire:model="pulse" placeholder="78 bpm"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs focus:border-teal-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Weight</label>
                            <input type="text" wire:model="weight" placeholder="65 kg"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-1.5 text-xs focus:border-teal-500 outline-none">
                        </div>
                    </div>

                    <!-- Symptoms & Diagnosis -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Presenting Symptoms *</label>
                            <textarea wire:model="symptoms" rows="3" placeholder="e.g., Fever for 2 days, dry cough..."
                                      class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none"></textarea>
                            @error('symptoms') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Clinical Diagnosis *</label>
                            <textarea wire:model="diagnosis" rows="3" placeholder="e.g., Acute Viral Upper Respiratory Infection"
                                      class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none"></textarea>
                            @error('diagnosis') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Medicines & Dosage Repeater -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-semibold uppercase tracking-wider text-slate-700">Rx — Prescribed Medicines</label>
                            <button type="button" wire:click="addMedicineRow"
                                    class="px-3 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-xs font-semibold transition">
                                + Add Medicine
                            </button>
                        </div>

                        <div class="space-y-2.5">
                            @foreach ($medicines as $index => $med)
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 rounded-xl bg-slate-50 border border-slate-200 items-start">
                                    <div class="sm:col-span-4">
                                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Medicine Name *</label>
                                        <input type="text" wire:model="medicines.{{ $index }}.medicine_name"
                                               placeholder="Tab. Dolo 650mg"
                                               class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-teal-500 outline-none">
                                        @error("medicines.$index.medicine_name") <p class="text-[11px] text-rose-600 mt-0.5">{{ $message }}</p> @enderror
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Dosage</label>
                                        <select wire:model="medicines.{{ $index }}.dosage"
                                                class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs focus:border-teal-500 outline-none">
                                            <option value="1-0-1">1-0-1</option>
                                            <option value="1-1-1">1-1-1</option>
                                            <option value="1-0-0">1-0-0</option>
                                            <option value="0-1-0">0-1-0</option>
                                            <option value="0-0-1">0-0-1</option>
                                            <option value="SOS">SOS</option>
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Timing</label>
                                        <select wire:model="medicines.{{ $index }}.timing"
                                                class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs focus:border-teal-500 outline-none">
                                            <option value="After Food">After Food</option>
                                            <option value="Before Food">Before Food</option>
                                            <option value="Bedtime">Bedtime</option>
                                            <option value="With Water">With Water</option>
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-medium text-slate-500 mb-1">Duration</label>
                                        <input type="text" wire:model="medicines.{{ $index }}.duration" placeholder="5 Days"
                                               class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs focus:border-teal-500 outline-none">
                                    </div>
                                    <div class="sm:col-span-2 flex items-end gap-1.5 pt-4 sm:pt-5">
                                        <input type="text" wire:model="medicines.{{ $index }}.instructions" placeholder="Note"
                                               class="w-full rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-xs focus:border-teal-500 outline-none">
                                        @if (count($medicines) > 1)
                                            <button type="button" wire:click="removeMedicineRow({{ $index }})"
                                                    class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-50">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Advice & Follow-up -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Doctor's Advice / Instructions</label>
                            <input type="text" wire:model="advice" placeholder="e.g., Drink warm water, rest for 2 days"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Follow-up Date</label>
                            <input type="date" wire:model="followUpDate"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-slate-100">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold shadow-sm transition">
                            Save Prescription & Complete Visit
                        </button>
                    </div>
                </form>
            @else
                <div class="py-16 text-center text-slate-500">
                    <p class="text-sm font-medium">Select an appointment from the OPD queue on the left to begin consultation.</p>
                </div>
            @endif
        </div>
    </div>
</div>
