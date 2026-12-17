<div class="space-y-6">
    @if (session()->has('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left Card: Book Appointment & Generate Token -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm h-fit">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Book Slot & Token</h2>
                    <p class="text-xs text-slate-500">Auto-generates sequential OPD token</p>
                </div>
                <button wire:click="openPatientModal" type="button"
                        class="px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-semibold transition">
                    + New Patient
                </button>
            </div>

            <form wire:submit="bookAppointment" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Select Patient</label>
                    <select wire:model="selectedPatientId"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none">
                        <option value="">-- Choose Registered Patient --</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}">
                                {{ $patient->name }} ({{ $patient->patient_code }} · {{ $patient->phone }})
                            </option>
                        @endforeach
                    </select>
                    @error('selectedPatientId') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Consulting Doctor</label>
                    <select wire:model.live="selectedDoctorId"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none">
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}">
                                {{ $doctor->name }} ({{ $doctor->specialization }} · ₹{{ number_format((float) $doctor->consultation_fee, 0) }})
                            </option>
                        @endforeach
                    </select>
                    @error('selectedDoctorId') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Date</label>
                        <input type="date" wire:model="appointmentDate"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none">
                        @error('appointmentDate') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Time Slot</label>
                        <select wire:model="slotTime"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none">
                            @foreach ($slots as $slot)
                                <option value="{{ $slot }}">{{ $slot }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Visit Type</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center justify-center gap-2 rounded-xl border px-3 py-2 text-xs font-medium cursor-pointer {{ $visitType === 'New' ? 'bg-teal-50 border-teal-500 text-teal-800' : 'border-slate-200 text-slate-600' }}">
                            <input type="radio" wire:model.live="visitType" value="New" class="sr-only">
                            <span>New Visit</span>
                        </label>
                        <label class="flex items-center justify-center gap-2 rounded-xl border px-3 py-2 text-xs font-medium cursor-pointer {{ $visitType === 'Follow-up' ? 'bg-teal-50 border-teal-500 text-teal-800' : 'border-slate-200 text-slate-600' }}">
                            <input type="radio" wire:model.live="visitType" value="Follow-up" class="sr-only">
                            <span>Follow-up</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Chief Complaint / Notes</label>
                    <textarea wire:model="notes" rows="2" placeholder="e.g., Fever since yesterday evening"
                              class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none"></textarea>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 text-sm shadow-sm transition">
                    Generate Token & Book
                </button>
            </form>
        </div>

        <!-- Right Card: Token Queue & Status Management -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">OPD Token Queue</h2>
                    <p class="text-xs text-slate-500">Manage waiting room flow and consultation statuses</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search name or phone..."
                           class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs text-slate-800 focus:border-teal-500 outline-none w-44">
                    <input type="date" wire:model.live="filterDate"
                           class="rounded-xl border border-slate-300 px-2.5 py-1.5 text-xs text-slate-700 focus:border-teal-500 outline-none">
                    <select wire:model.live="filterStatus"
                            class="rounded-xl border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-teal-500 outline-none">
                        <option value="">All Status</option>
                        <option value="Waiting">Waiting</option>
                        <option value="In Consultation">In Consultation</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">Token</th>
                            <th class="px-5 py-3 text-left">Patient</th>
                            <th class="px-5 py-3 text-left">Doctor</th>
                            <th class="px-5 py-3 text-left">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($appointments as $appt)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-900 font-bold text-xs border border-slate-200">
                                        {{ $appt->formatted_token }}
                                    </span>
                                    <p class="text-[11px] text-slate-500 mt-1">{{ $appt->slot_time }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $appt->patient->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $appt->patient->phone }} · {{ $appt->patient->age }}y · {{ $appt->patient->blood_group }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-slate-800">{{ $appt->doctor->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $appt->doctor->room_no }} · {{ $appt->visit_type }}</p>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <select wire:change="updateStatus({{ $appt->id }}, $event.target.value)"
                                            class="rounded-full px-2.5 py-1 text-xs font-medium border outline-none cursor-pointer
                                            {{ $appt->status === 'In Consultation' ? 'bg-sky-50 text-sky-700 border-sky-200' : '' }}
                                            {{ $appt->status === 'Waiting' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                            {{ $appt->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : '' }}
                                            {{ $appt->status === 'Cancelled' ? 'bg-slate-100 text-slate-600 border-slate-200' : '' }}">
                                        <option value="Waiting" @selected($appt->status === 'Waiting')>Waiting</option>
                                        <option value="In Consultation" @selected($appt->status === 'In Consultation')>In Consultation</option>
                                        <option value="Completed" @selected($appt->status === 'Completed')>Completed</option>
                                        <option value="Cancelled" @selected($appt->status === 'Cancelled')>Cancelled</option>
                                    </select>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                    <a href="{{ route('consultations', ['appointment' => $appt->id]) }}"
                                       class="inline-block px-2.5 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-xs font-medium">
                                        Consult
                                    </a>
                                    <a href="{{ route('billing', ['appointment' => $appt->id]) }}"
                                       class="inline-block px-2.5 py-1 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-medium">
                                        Bill
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                    No appointments found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Patient Registration Modal -->
    @if ($showPatientModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4">
            <div class="w-full max-w-lg bg-white rounded-2xl border border-slate-200 shadow-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900">Quick Patient Registration</h3>
                        <p class="text-xs text-slate-500">Creates EHR profile and auto-selects for token booking</p>
                    </div>
                    <button wire:click="closePatientModal" type="button" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="registerPatient" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Full Name *</label>
                            <input type="text" wire:model="patientName" placeholder="e.g., Ramesh Kumar"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none">
                            @error('patientName') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Mobile Number *</label>
                            <input type="text" wire:model="patientPhone" placeholder="10-digit mobile"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none">
                            @error('patientPhone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Age *</label>
                            <input type="number" wire:model="patientAge" min="0" max="120" placeholder="Years"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none">
                            @error('patientAge') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Gender *</label>
                            <select wire:model="patientGender" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-teal-500 outline-none">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Blood Group *</label>
                            <select wire:model="patientBloodGroup" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-teal-500 outline-none">
                                @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                    <option value="{{ $bg }}">{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Address / Locality</label>
                            <input type="text" wire:model="patientAddress" placeholder="e.g., Velachery, Chennai"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 outline-none">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="closePatientModal"
                                class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold shadow-sm">
                            Save & Select Patient
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
