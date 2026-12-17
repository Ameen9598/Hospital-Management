<div wire:poll.5s class="space-y-6">
    @if (session()->has('status_message'))
        <div class="rounded-xl bg-teal-50 border border-teal-200 px-4 py-3 text-sm text-teal-800 flex items-center justify-between">
            <span>{{ session('status_message') }}</span>
            <span class="text-xs text-teal-600">Live Queue Updated</span>
        </div>
    @endif

    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Today's Appointments</p>
                <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $todayAppointmentsCount }}</p>
            <p class="mt-1 text-xs text-slate-500">Scheduled OPD tokens today</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Waiting Patients</p>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $waitingCount }}</p>
            <p class="mt-1 text-xs text-amber-700 font-medium">In reception waiting lounge</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Today's Revenue</p>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 8.25H9m6 3H9m3 6l-3-3h1.5a3 3 0 100-6M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">₹{{ number_format((float) $todayRevenue, 2) }}</p>
            <p class="mt-1 text-xs text-emerald-700 font-medium">Collected via Cash / UPI / Card</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Patients</p>
                <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalPatients }}</p>
            <p class="mt-1 text-xs text-slate-500">Registered EHR profiles</p>
        </div>
    </div>

    <!-- Now Serving Doctor Rooms -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($doctors as $doctor)
            @php
                $current = $doctor->appointments->first();
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center justify-between">
                <div class="min-w-0 pr-3">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">{{ $doctor->room_no }}</span>
                        <span class="text-xs text-teal-700 font-medium truncate">{{ $doctor->specialization }}</span>
                    </div>
                    <p class="text-sm font-semibold text-slate-900 mt-1 truncate">{{ $doctor->name }}</p>
                    <p class="text-xs text-slate-500 mt-0.5 truncate">
                        @if ($current)
                            Consulting: <span class="font-medium text-slate-700">{{ $current->patient->name }}</span>
                        @else
                            Room available for next token
                        @endif
                    </p>
                </div>
                <div class="shrink-0 text-right">
                    @if ($current)
                        <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 font-bold text-sm">
                            {{ $current->formatted_token }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-400 font-medium text-xs">
                            Idle
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- Live Token / Queue Monitor Widget -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-slate-900 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                    Live Token & Queue Monitor
                </h2>
                <p class="text-xs text-slate-500">Real-time OPD queue for {{ now()->format('d M Y') }} (auto-refreshes every 5s)</p>
            </div>
            <div class="flex items-center gap-2.5">
                <select wire:model.live="selectedDoctorId"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none">
                    <option value="">All Doctors</option>
                    @foreach ($doctors as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                    @endforeach
                </select>
                <a href="{{ route('appointments') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white px-3.5 py-1.5 text-xs font-semibold shadow-sm transition">
                    + New Token
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Token</th>
                        <th class="px-6 py-3 text-left">Patient</th>
                        <th class="px-6 py-3 text-left">Doctor & Room</th>
                        <th class="px-6 py-3 text-left">Slot</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-right">Quick Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($liveQueue as $appt)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-900 font-bold text-xs border border-slate-200">
                                    {{ $appt->formatted_token }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $appt->patient->name }}</p>
                                <p class="text-xs text-slate-500">{{ $appt->patient->patient_code }} · {{ $appt->patient->age }}y / {{ $appt->patient->blood_group }}</p>
                            </td>
                            <td class="px-6 py-3.5">
                                <p class="font-medium text-slate-800">{{ $appt->doctor->name }}</p>
                                <p class="text-xs text-slate-500">{{ $appt->doctor->room_no }} · {{ $appt->doctor->specialization }}</p>
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-xs text-slate-600 font-medium">
                                {{ $appt->slot_time }}
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap">
                                @php
                                    $badgeClasses = match($appt->status) {
                                        'In Consultation' => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'Waiting' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $badgeClasses }}">
                                    {{ $appt->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                @if ($appt->status === 'Waiting')
                                    <button wire:click="updateStatus({{ $appt->id }}, 'In Consultation')"
                                            class="px-2.5 py-1 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-medium transition">
                                        Call In
                                    </button>
                                @elseif ($appt->status === 'In Consultation')
                                    <a href="{{ route('consultations', ['appointment' => $appt->id]) }}"
                                       class="inline-block px-2.5 py-1 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-xs font-medium transition">
                                        Open Rx
                                    </a>
                                    <button wire:click="updateStatus({{ $appt->id }}, 'Completed')"
                                            class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-medium transition">
                                        Complete
                                    </button>
                                @elseif ($appt->status === 'Completed')
                                    @if ($appt->prescription)
                                        <a href="{{ route('prescriptions.print', $appt->prescription->id) }}" target="_blank"
                                           class="inline-block px-2.5 py-1 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-medium transition">
                                            Print Rx
                                        </a>
                                    @endif
                                    @if (!$appt->bill)
                                        <a href="{{ route('billing', ['appointment' => $appt->id]) }}"
                                           class="inline-block px-2.5 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 text-xs font-medium transition">
                                            Bill Now
                                        </a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                No appointments queued for today. Book a token from the Appointments page.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
