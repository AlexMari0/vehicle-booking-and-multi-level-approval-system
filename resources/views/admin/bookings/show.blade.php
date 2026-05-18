<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Booking Request Details') }} - <span class="text-indigo-600">{{ $booking->booking_code }}</span>
            </h2>
            <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                &larr; {{ __('Back to List') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Messages -->
            @if (session('success'))
                <div class="p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-md shadow-sm">
                    <div class="flex">
                        <svg class="h-5 w-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-md shadow-sm">
                    <div class="flex">
                        <svg class="h-5 w-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Booking Information (Left / Two Columns Width) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- General Details -->
                    <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs text-gray-400 font-bold uppercase tracking-wider block">Booking Code</span>
                                    <h3 class="text-2xl font-extrabold text-indigo-600">{{ $booking->booking_code }}</h3>
                                </div>
                                <div>
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                            'partially_approved' => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'approved' => 'bg-green-100 text-green-800 border-green-200',
                                            'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                            'completed' => 'bg-teal-100 text-teal-800 border-teal-200',
                                            'cancelled' => 'bg-orange-100 text-orange-800 border-orange-200',
                                        ];
                                        $badgeClass = $statusClasses[$booking->status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="px-4 py-1.5 inline-flex text-xs leading-5 font-extrabold rounded-full border {{ $badgeClass }} uppercase tracking-wider shadow-sm">
                                        {{ str_replace('_', ' ', $booking->status) }}
                                    </span>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Journey / Route Info -->
                            <div class="mb-6">
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Route & Schedule</h4>
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-gray-50 p-4 rounded-xl gap-4">
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Origin Point</div>
                                        <div class="text-base font-bold text-slate-800">{{ $booking->origin }}</div>
                                    </div>
                                    <div class="text-2xl text-indigo-500 font-bold hidden sm:block">&rarr;</div>
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Destination Point</div>
                                        <div class="text-base font-bold text-slate-800">{{ $booking->destination }}</div>
                                    </div>
                                    <div class="sm:text-right border-t sm:border-t-0 pt-2 sm:pt-0 w-full sm:w-auto">
                                        <div class="text-xs text-gray-400 font-semibold">Schedule</div>
                                        <div class="text-sm font-bold text-slate-800">
                                            {{ \Carbon\Carbon::parse($booking->start_datetime)->format('d M Y, H:i') }}
                                        </div>
                                        <div class="text-xs text-gray-500 font-semibold mt-0.5">
                                            to {{ \Carbon\Carbon::parse($booking->end_datetime)->format('d M Y, H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Purpose -->
                            <div>
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1.5">Purpose of Trip</h4>
                                <p class="text-sm text-gray-700 bg-gray-50 p-4 rounded-xl leading-relaxed whitespace-pre-line">{{ $booking->purpose }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Assigned Resources -->
                    <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                Assigned Resources
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Vehicle Details -->
                                <div class="bg-gray-50 p-4 rounded-xl flex items-start border border-slate-100">
                                    <div class="p-3 bg-indigo-100 rounded-lg text-indigo-600 mr-4">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider block">Assigned Vehicle</span>
                                        <h4 class="text-base font-bold text-gray-900 mt-0.5">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</h4>
                                        <div class="text-xs text-gray-600 mt-1">Plate Number: <span class="font-mono font-bold">{{ $booking->vehicle->plate_number }}</span></div>
                                        <div class="text-xs text-gray-600 mt-0.5">Ownership: <span class="font-semibold">{{ ucfirst($booking->vehicle->ownership) }}</span></div>
                                        <div class="text-xs text-gray-600 mt-0.5">Year: {{ $booking->vehicle->year }}</div>
                                    </div>
                                </div>

                                <!-- Driver Details -->
                                <div class="bg-gray-50 p-4 rounded-xl flex items-start border border-slate-100">
                                    <div class="p-3 bg-emerald-100 rounded-lg text-emerald-600 mr-4">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider block">Assigned Driver</span>
                                        <h4 class="text-base font-bold text-gray-900 mt-0.5">{{ $booking->driver->user->name }}</h4>
                                        <div class="text-xs text-gray-600 mt-1">License Number: <span class="font-mono font-bold">{{ $booking->driver->license_number }}</span></div>
                                        <div class="text-xs text-gray-600 mt-0.5">License Expiry: {{ \Carbon\Carbon::parse($booking->driver->license_expiry)->format('d M Y') }}</div>
                                        <div class="text-xs text-slate-600 mt-1 font-semibold">Contact: <span class="text-indigo-600 font-extrabold">{{ $booking->driver->contact_number }}</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approval Chain / Timeline (Right Column) -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center">
                                <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Approval Hierarchy
                            </h3>

                            <!-- Approval Flow list -->
                            <div class="relative pl-6 border-l-2 border-indigo-150 space-y-8 ml-2.5">
                                @foreach ($booking->approvals->sortBy('level') as $approval)
                                    @php
                                        $dotClasses = [
                                            'pending' => 'bg-yellow-500 ring-yellow-100',
                                            'approved' => 'bg-green-500 ring-green-100',
                                            'rejected' => 'bg-red-500 ring-red-100',
                                        ];
                                        $dotClass = $dotClasses[$approval->status] ?? 'bg-gray-500 ring-gray-100';

                                        $isCurrentLevel = $booking->status !== 'rejected' && $booking->status !== 'cancelled' && $booking->status !== 'completed' && $booking->current_approval_level == $approval->level && $approval->status === 'pending';
                                    @endphp
                                    <div class="relative">
                                        <!-- Bullet Point indicator -->
                                        <div class="absolute -left-9 top-1.5 w-4 h-4 rounded-full {{ $dotClass }} ring-4 flex items-center justify-center shadow-sm">
                                            @if ($approval->status === 'approved')
                                                <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            @elseif ($approval->status === 'rejected')
                                                <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            @endif
                                        </div>

                                        <!-- Approver details - Display Actual Name responsible -->
                                        <div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-extrabold text-slate-800 block">{{ $approval->approver->name }}</span>
                                                @if ($isCurrentLevel)
                                                    <span class="px-2 py-0.5 text-[9px] font-black bg-indigo-100 text-indigo-800 border border-indigo-200 rounded-full animate-pulse uppercase tracking-wider">ACTIVE REVIEWER</span>
                                                @endif
                                            </div>
                                            <span class="text-[10px] text-indigo-500 font-bold block uppercase tracking-wider mt-0.5">
                                                Level {{ $approval->level }} Approver ({{ $approval->level === 1 ? 'Supervisor' : 'Head of Office' }})
                                            </span>
                                            <div class="text-[10px] text-gray-400 font-semibold mt-0.5">{{ $approval->approver->email }}</div>

                                            <div class="mt-2 text-xs flex items-center gap-1.5">
                                                <span class="font-bold text-slate-500">Status:</span>
                                                <span class="uppercase font-extrabold text-[10px] tracking-wider
                                                    @if ($approval->status === 'approved') text-green-600
                                                    @elseif ($approval->status === 'rejected') text-red-600
                                                    @else text-yellow-600
                                                    @endif">
                                                    {{ $approval->status }}
                                                </span>
                                            </div>

                                            @if ($approval->note)
                                                <div class="mt-2 text-xs bg-gray-50 border border-gray-150 p-2.5 rounded-lg italic text-gray-600 leading-relaxed">
                                                    "{{ $approval->note }}"
                                                </div>
                                            @endif

                                            @if ($approval->acted_at)
                                                <div class="mt-1 text-[10px] text-gray-400 font-semibold">
                                                    Action at: {{ \Carbon\Carbon::parse($approval->acted_at)->format('d M Y H:i') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Footer Details -->
                        <div class="p-6 bg-gray-50 border-t border-gray-100">
                            <span class="text-xs text-gray-400 font-bold block uppercase tracking-wider mb-2">Requester info</span>
                            <div class="text-sm font-bold text-gray-900">{{ $booking->requester->name }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $booking->requester->email }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">Location: <span class="font-semibold">{{ $booking->requester->location->name ?? 'N/A' }}</span></div>

                            @if (in_array($booking->status, ['pending', 'partially_approved']))
                                <hr class="my-4">
                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')" class="w-full">
                                    @csrf
                                    @method('DELETE')
                                    <!-- Clean secondary styled button consistent with lists page cancel -->
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-white border border-slate-300 rounded-xl font-bold text-xs text-slate-700 uppercase tracking-widest shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                                        Cancel Booking Request
                                    </button>
                                </form>
                            @endif

                            @if ($booking->status === 'approved')
                                <hr class="my-4">
                                <form action="{{ route('admin.bookings.complete', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to mark this trip as completed and release vehicle & driver?')" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-950 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition shadow-sm">
                                        Complete Trip & Release Assets
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chronological Audit Trail Timeline -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-sm font-extrabold text-slate-800 mb-6 flex items-center">
                        <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Chronological Trip Audit Trail
                    </h3>

                    <!-- Timeline list -->
                    <div class="relative pl-6 border-l border-slate-200 space-y-6 ml-3">
                        @foreach ($activities as $activity)
                            @php
                                $isSubmission = str_contains(strtolower($activity->description), 'created');
                                $isApproval = str_contains(strtolower($activity->description), 'approved');
                                $isRejection = str_contains(strtolower($activity->description), 'rejected');
                                $isCancellation = str_contains(strtolower($activity->description), 'cancelled');
                                $isCompletion = str_contains(strtolower($activity->description), 'completed');

                                $markerColor = 'bg-slate-400';
                                if ($isSubmission) $markerColor = 'bg-indigo-500';
                                elseif ($isApproval) $markerColor = 'bg-green-500';
                                elseif ($isRejection) $markerColor = 'bg-red-500';
                                elseif ($isCancellation) $markerColor = 'bg-orange-500';
                                elseif ($isCompletion) $markerColor = 'bg-slate-700';
                            @endphp
                            <div class="relative">
                                <!-- Small colored bullet -->
                                <div class="absolute -left-[31px] top-1.5 w-3.5 h-3.5 rounded-full {{ $markerColor }} border-2 border-white shadow-sm"></div>
                                
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                    <div class="text-xs font-bold text-slate-800">
                                        {{ $activity->description }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-semibold">
                                        {{ \Carbon\Carbon::parse($activity->created_at)->format('M d, Y \a\t h:i A') }}
                                    </div>
                                </div>
                                <div class="text-[10px] text-slate-500 mt-0.5">
                                    Actioned by: <span class="font-bold text-slate-700">{{ $activity->causer_name }}</span>
                                </div>
                            </div>
                        @endforeach

                        <!-- Current Progress Active Marker -->
                        @if ($booking->status === 'pending')
                            <div class="relative">
                                <div class="absolute -left-[31px] top-1.5 w-3.5 h-3.5 rounded-full bg-yellow-500 border-2 border-white shadow-sm animate-pulse"></div>
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                    <div class="text-xs font-bold text-yellow-600 flex items-center gap-1.5">
                                        <span>Waiting for Level 1 (Supervisor) approval</span>
                                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-yellow-500 animate-ping"></span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-semibold">
                                        In progress
                                    </div>
                                </div>
                                <div class="text-[10px] text-slate-500 mt-0.5">
                                    Waiting for Supervisor since <span class="font-bold">{{ \Carbon\Carbon::parse($booking->created_at)->format('M d, Y \a\t h:i A') }}</span>
                                </div>
                            </div>
                        @elseif ($booking->status === 'partially_approved')
                            @php
                                $l1 = $booking->approvals->firstWhere('level', 1);
                            @endphp
                            <div class="relative">
                                <div class="absolute -left-[31px] top-1.5 w-3.5 h-3.5 rounded-full bg-yellow-500 border-2 border-white shadow-sm animate-pulse"></div>
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                    <div class="text-xs font-bold text-yellow-600 flex items-center gap-1.5">
                                        <span>Waiting for Level 2 (Office Head) approval</span>
                                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-yellow-500 animate-ping"></span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-semibold">
                                        In progress
                                    </div>
                                </div>
                                <div class="text-[10px] text-slate-500 mt-0.5">
                                    Waiting for Office Head since <span class="font-bold">{{ $l1 && $l1->acted_at ? \Carbon\Carbon::parse($l1->acted_at)->format('M d, Y \a\t h:i A') : \Carbon\Carbon::parse($booking->created_at)->format('M d, Y \a\t h:i A') }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
