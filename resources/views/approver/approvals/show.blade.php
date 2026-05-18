<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Review Booking Request') }} - <span class="text-indigo-600">{{ $approval->booking->booking_code }}</span>
            </h2>
            <a href="{{ route('approver.approvals.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                &larr; {{ __('Back to Inbox') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Messages -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-md shadow-sm">
                    <div class="flex">
                        <svg class="h-5 w-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-md shadow-sm">
                    <div class="flex">
                        <svg class="h-5 w-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @php
                $booking = $approval->booking;
                $isPendingAction = $approval->status === 'pending' && 
                                   $booking->current_approval_level == $approval->level && 
                                   in_array($booking->status, ['pending', 'partially_approved']);
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Details Section (2 Cols Wide) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- General Details Card -->
                    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs text-gray-400 font-bold uppercase tracking-wider block">Booking Code</span>
                                    <h3 class="text-2xl font-extrabold text-indigo-600">{{ $booking->booking_code }}</h3>
                                    <span class="text-xs text-gray-500 font-semibold mt-1 block">Requested by: {{ $booking->requester->name }} ({{ $booking->requester->location->name ?? 'N/A' }})</span>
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
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-gray-50 p-4 rounded-lg gap-4">
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Origin Point</div>
                                        <div class="text-base font-bold text-gray-900">{{ $booking->origin }}</div>
                                    </div>
                                    <div class="text-2xl text-indigo-500 font-bold hidden sm:block">&rarr;</div>
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold">Destination Point</div>
                                        <div class="text-base font-bold text-gray-900">{{ $booking->destination }}</div>
                                    </div>
                                    <div class="sm:text-right border-t sm:border-t-0 pt-2 sm:pt-0 w-full sm:w-auto">
                                        <div class="text-xs text-gray-400 font-semibold">Schedule</div>
                                        <div class="text-sm font-bold text-gray-900">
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
                                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Purpose of Trip</h4>
                                <p class="text-sm text-gray-700 bg-gray-50 p-4 rounded-lg leading-relaxed whitespace-pre-line">{{ $booking->purpose }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Assigned Resources Card -->
                    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                Assigned Resources
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Vehicle Details -->
                                <div class="bg-gray-50 p-4 rounded-lg flex items-start">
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
                                <div class="bg-gray-50 p-4 rounded-lg flex items-start">
                                    <div class="p-3 bg-emerald-100 rounded-lg text-emerald-600 mr-4">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-400 font-bold uppercase tracking-wider block">Assigned Driver</span>
                                        <h4 class="text-base font-bold text-gray-900 mt-0.5">{{ $booking->driver->user->name }}</h4>
                                        <div class="text-xs text-gray-600 mt-1">License Number: <span class="font-mono font-bold">{{ $booking->driver->license_number }}</span></div>
                                        <div class="text-xs text-gray-600 mt-0.5">License Expiry: {{ \Carbon\Carbon::parse($booking->driver->license_expiry)->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Decision Card & Approval Chain Sidebar (1 Col Wide) -->
                <div class="space-y-6">
                    <!-- Approval Decision Card -->
                    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Your Decision
                            </h3>

                            @if ($isPendingAction)
                                <form action="{{ route('approver.approvals.update', $approval->id) }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label for="note" class="block text-sm font-semibold text-gray-700 mb-1">Feedback Note (Optional)</label>
                                        <textarea name="note" id="note" rows="3" placeholder="Provide notes or feedback regarding this booking request..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">{{ old('note') }}</textarea>
                                    </div>

                                    <div class="flex flex-col gap-2.5 pt-2">
                                        <button type="submit" name="action" value="approve" onclick="return confirm('Are you sure you want to APPROVE this booking request?')" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-green-600 to-emerald-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:from-green-700 hover:to-emerald-700 active:from-green-900 active:to-emerald-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-md transition cursor-pointer">
                                            Approve Request
                                        </button>
                                        <button type="submit" name="action" value="reject" onclick="return confirm('Are you sure you want to REJECT this booking request?')" class="w-full inline-flex items-center justify-center px-4 py-2.5 border border-red-300 rounded-md font-bold text-xs text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 shadow-sm transition cursor-pointer">
                                            Reject Request
                                        </button>
                                    </div>
                                </form>
                            @else
                                <!-- Decision has already been made, show action summary -->
                                <div class="bg-gray-50 p-4 rounded-lg border border-gray-150">
                                    <div class="text-xs text-gray-400 font-bold uppercase tracking-wider">Your Decision Status</div>
                                    @php
                                        $actionBadge = $approval->status === 'approved' 
                                            ? 'text-green-600' 
                                            : ($approval->status === 'rejected' ? 'text-red-600' : 'text-gray-600');
                                    @endphp
                                    <div class="text-lg font-black {{ $actionBadge }} uppercase tracking-wider mt-0.5">
                                        {{ $approval->status === 'pending' ? 'Not Active / Expired' : $approval->status }}
                                    </div>

                                    @if ($approval->acted_at)
                                        <div class="text-[10px] text-gray-400 font-semibold mt-1">
                                            Acted on: {{ \Carbon\Carbon::parse($approval->acted_at)->format('d M Y H:i') }}
                                        </div>
                                    @endif

                                    @if ($approval->note)
                                        <div class="mt-3 text-xs bg-white border border-gray-250 p-3 rounded italic text-gray-600 whitespace-pre-line leading-relaxed">
                                            "{{ $approval->note }}"
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Approval Chain Progress Card -->
                    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-100">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                Approval Hierarchy Progress
                            </h3>

                            <!-- Approval Flow list -->
                            <div class="relative pl-6 border-l-2 border-indigo-100 space-y-6">
                                @foreach ($booking->approvals->sortBy('level') as $bApproval)
                                    @php
                                        $dotClasses = [
                                            'pending' => 'bg-yellow-500 ring-yellow-100',
                                            'approved' => 'bg-green-500 ring-green-100',
                                            'rejected' => 'bg-red-500 ring-red-100',
                                        ];
                                        $dotClass = $dotClasses[$bApproval->status] ?? 'bg-gray-500 ring-gray-100';

                                        $isCurrentActive = $booking->status !== 'rejected' && $booking->status !== 'cancelled' && $booking->status !== 'completed' && $booking->current_approval_level == $bApproval->level && $bApproval->status === 'pending';
                                        
                                        $isCurrentApprover = $bApproval->approver_id === auth()->id();
                                    @endphp
                                    <div class="relative">
                                        <!-- Bullet Point indicator -->
                                        <div class="absolute -left-9 top-1.5 w-4 h-4 rounded-full {{ $dotClass }} ring-4 flex items-center justify-center">
                                            @if ($bApproval->status === 'approved')
                                                <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            @elseif ($bApproval->status === 'rejected')
                                                <svg class="w-2 h-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            @endif
                                        </div>

                                        <!-- Approver details -->
                                        <div>
                                            <div class="flex items-center justify-between">
                                                <span class="text-xs font-bold text-gray-900">Level {{ $bApproval->level }} Approver</span>
                                                @if ($isCurrentActive)
                                                    <span class="px-1.5 py-0.5 text-[8px] font-bold bg-indigo-100 text-indigo-800 border border-indigo-200 rounded-full animate-pulse">ACTIVE</span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-700 font-semibold mt-0.5">
                                                {{ $bApproval->approver->name }} 
                                                @if ($isCurrentApprover)
                                                    <span class="text-[10px] text-indigo-600 font-bold ml-1">(You)</span>
                                                @endif
                                            </div>
                                            <div class="text-[10px] text-gray-400">{{ $bApproval->approver->email }}</div>

                                            <div class="mt-1.5 text-[10px] flex items-center gap-1.5">
                                                <span class="font-bold">Status:</span>
                                                <span class="uppercase font-black text-[9px] tracking-wider
                                                    @if ($bApproval->status === 'approved') text-green-600
                                                    @elseif ($bApproval->status === 'rejected') text-red-600
                                                    @else text-yellow-600
                                                    @endif">
                                                    {{ $bApproval->status }}
                                                </span>
                                            </div>

                                            @if ($bApproval->note)
                                                <div class="mt-2 text-[10px] bg-gray-50 border border-gray-150 p-2 rounded italic text-gray-600">
                                                    "{{ $bApproval->note }}"
                                                </div>
                                            @endif

                                            @if ($bApproval->acted_at)
                                                <div class="mt-1 text-[9px] text-gray-400 font-semibold">
                                                    Action at: {{ \Carbon\Carbon::parse($bApproval->acted_at)->format('d M Y H:i') }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
