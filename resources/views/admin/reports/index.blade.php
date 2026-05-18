<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Periodic Booking Reports') }}
            </h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.reports.export', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-slate-900 border border-transparent rounded-md font-extrabold text-xs text-white uppercase tracking-widest hover:bg-indigo-650 focus:outline-none focus:ring focus:ring-indigo-300 transition shadow-[0_2px_8px_rgba(15,23,42,0.08)]">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export to Excel
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Aggregate Metrics Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1: Total Bookings -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Period Bookings</span>
                        <span class="text-2xl font-black text-slate-800 block">{{ $totalBookings }}</span>
                        <span class="text-xs text-slate-500 font-semibold block">Total scheduled requests</span>
                    </div>
                    <div class="p-3.5 bg-indigo-50 text-indigo-600 rounded-2xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                    </div>
                </div>

                <!-- Card 2: Authorized Trips -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Authorized Trips</span>
                        <span class="text-2xl font-black text-slate-800 block">{{ $totalApproved }}</span>
                        <span class="text-xs text-green-600 font-bold block">Approved / Completed status</span>
                    </div>
                    <div class="p-3.5 bg-green-50/70 text-green-600 rounded-2xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <!-- Card 3: Estimated Mileage -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Fleet Distance (Est.)</span>
                        <span class="text-2xl font-black text-slate-800 block">{{ number_format($totalMileage) }} km</span>
                        <span class="text-xs text-indigo-500 font-semibold block">Calculated route itineraries</span>
                    </div>
                    <div class="p-3.5 bg-amber-50/70 text-amber-600 rounded-2xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Filters Card -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Filter Reporting Parameters
                    </h3>

                    <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <!-- Start Date -->
                        <div>
                            <label for="start_date" class="block text-xs font-semibold text-gray-700 mb-1">Start Date</label>
                            <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                        </div>

                        <!-- End Date -->
                        <div>
                            <label for="end_date" class="block text-xs font-semibold text-gray-700 mb-1">End Date</label>
                            <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-xs font-semibold text-gray-700 mb-1">Trip Status</label>
                            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                                <option value="">-- All Statuses --</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="partially_approved" {{ request('status') === 'partially_approved' ? 'selected' : '' }}>Partially Approved</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <!-- Vehicle -->
                        <div>
                            <label for="vehicle_id" class="block text-xs font-semibold text-gray-700 mb-1">Assigned Vehicle</label>
                            <select name="vehicle_id" id="vehicle_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                                <option value="">-- All Vehicles --</option>
                                @foreach ($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                        {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->plate_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Location -->
                        <div>
                            <label for="location_id" class="block text-xs font-semibold text-gray-700 mb-1">Requester Location</label>
                            <select name="location_id" id="location_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                                <option value="">-- All Locations --</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }} ({{ ucfirst($location->type) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Buttons Row -->
                        <div class="md:col-span-5 flex justify-end gap-2 pt-2 border-t border-gray-100">
                            <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 transition">
                                Reset Filters
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-950 focus:ring focus:ring-indigo-300 transition shadow-sm">
                                Apply Parameters
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                
                <!-- Connected Active Filters Banner -->
                <div class="bg-indigo-50/45 border-b border-slate-100 p-4 flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black text-indigo-700 bg-indigo-100 uppercase tracking-wider border border-indigo-200">
                            <svg class="w-3 h-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Active Parameters View
                        </span>
                        <div class="flex flex-wrap gap-2 text-xs font-semibold text-slate-600">
                            <span class="bg-white/80 border border-slate-200 px-2.5 py-0.5 rounded-lg shadow-sm">
                                Range: <span class="text-indigo-600 font-bold">{{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }}</span> - <span class="text-indigo-600 font-bold">{{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}</span>
                            </span>
                            
                            @if(request('status'))
                                <span class="bg-white/80 border border-slate-200 px-2.5 py-0.5 rounded-lg shadow-sm flex items-center gap-1">
                                    Status: <span class="text-indigo-600 font-extrabold uppercase text-[10px]">{{ str_replace('_', ' ', request('status')) }}</span>
                                </span>
                            @endif

                            @if(request('vehicle_id'))
                                @php $selV = $vehicles->firstWhere('id', request('vehicle_id')); @endphp
                                @if($selV)
                                    <span class="bg-white/80 border border-slate-200 px-2.5 py-0.5 rounded-lg shadow-sm">
                                        Vehicle: <span class="text-indigo-600 font-bold">{{ $selV->brand }} {{ $selV->model }}</span>
                                    </span>
                                @endif
                            @endif

                            @if(request('location_id'))
                                @php $selL = $locations->firstWhere('id', request('location_id')); @endphp
                                @if($selL)
                                    <span class="bg-white/80 border border-slate-200 px-2.5 py-0.5 rounded-lg shadow-sm">
                                        Location: <span class="text-indigo-600 font-bold">{{ $selL->name }}</span>
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>
                    
                    @if(request('status') || request('vehicle_id') || request('location_id') || request('start_date') !== now()->startOfMonth()->format('Y-m-d') || request('end_date') !== now()->endOfMonth()->format('Y-m-d'))
                        <a href="{{ route('admin.reports.index') }}" class="text-[10px] font-black text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/60 px-3 py-1 rounded-lg uppercase tracking-wider transition">
                            Reset All Filters
                        </a>
                    @endif
                </div>

                <!-- Table Legend Bar -->
                <div class="px-6 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between flex-wrap gap-2">
                    <div class="flex items-center gap-4 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider">
                        <span>Approvals Progression Legend:</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-500 ring-4 ring-green-100"></span> Approved</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-yellow-500 ring-4 ring-yellow-100"></span> Pending</span>
                        <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-red-500 ring-4 ring-red-100"></span> Rejected</span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-semibold italic">L1 = Supervisor (Level 1), L2 = Head of Office (Level 2). Hover L1/L2 for detail.</span>
                </div>

                <div class="p-6 bg-white overflow-x-auto">
                    @if ($bookings->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Booking Code</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Requester</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Vehicle & Driver</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Route & Schedule</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Approvals Progression</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($bookings as $booking)
                                    <tr class="hover:bg-indigo-50/20 odd:bg-white even:bg-slate-50/20 transition duration-150">
                                        <!-- Code -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-bold text-indigo-600 block">
                                                {{ $booking->booking_code }}
                                            </span>
                                            <span class="text-xs text-gray-400">
                                                Created {{ $booking->created_at->format('d M Y') }}
                                            </span>
                                        </td>
 
                                        <!-- Requester -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900">{{ $booking->requester->name }}</div>
                                            <div class="text-xs text-indigo-500 font-bold uppercase tracking-wider mt-0.5">
                                                {{ $booking->requester->location->name ?? 'N/A' }}
                                            </div>
                                        </td>
 
                                        <!-- Vehicle & Driver -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 font-semibold">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</div>
                                            <div class="text-xs font-mono text-gray-500">Plate: {{ $booking->vehicle->plate_number }}</div>
                                            <div class="text-xs text-gray-400 mt-0.5">Driver: {{ $booking->driver->user->name }}</div>
                                        </td>
 
                                        <!-- Route -->
                                        <td class="px-6 py-4">
                                            <div class="text-xs text-gray-900 font-bold">{{ $booking->origin }} &rarr; {{ $booking->destination }}</div>
                                            <div class="text-[10px] text-gray-500 mt-1">
                                                {{ \Carbon\Carbon::parse($booking->start_datetime)->format('d M Y H:i') }}
                                            </div>
                                            <div class="text-[10px] text-gray-400">
                                                to {{ \Carbon\Carbon::parse($booking->end_datetime)->format('d M Y H:i') }}
                                            </div>
                                        </td>
 
                                        <!-- Status -->
                                        <td class="px-6 py-4 whitespace-nowrap">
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
                                            <span class="px-2.5 py-0.5 inline-flex text-[10px] leading-5 font-extrabold rounded-full border {{ $badgeClass }} uppercase tracking-wider">
                                                {{ str_replace('_', ' ', $booking->status) }}
                                            </span>
                                        </td>
 
                                        <!-- Approvers Progress -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-1.5">
                                                @foreach ($booking->approvals->sortBy('level') as $approval)
                                                    @php
                                                        $dotClasses = [
                                                            'pending' => 'bg-yellow-500 ring-yellow-100',
                                                            'approved' => 'bg-green-500 ring-green-100',
                                                            'rejected' => 'bg-red-500 ring-red-100',
                                                        ];
                                                        $dotClass = $dotClasses[$approval->status] ?? 'bg-gray-500';
                                                        
                                                        // Descriptive tooltip explaining exactly who, their role, their decision and time
                                                        $roleName = $approval->level === 1 ? 'Supervisor (Level 1)' : 'Office Head (Level 2)';
                                                        $statusName = ucfirst($approval->status);
                                                        $actedAt = $approval->acted_at ? ' on ' . \Carbon\Carbon::parse($approval->acted_at)->format('d M Y H:i') : '';
                                                        $tooltipText = "{$roleName}: {$approval->approver->name} - {$statusName}{$actedAt}";
                                                    @endphp
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold text-white {{ $dotClass }} uppercase tracking-widest shadow-sm cursor-help" title="{{ $tooltipText }}">
                                                        L{{ $approval->level }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
 
                                        <!-- View Actions -->
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('admin.bookings.show', $booking->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded-md text-xs font-bold transition">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
 
                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $bookings->links() }}
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h3 class="text-lg font-bold mb-1">No bookings match criteria</h3>
                            <p class="text-sm">Try resetting filters to show full database records.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- Script Block for automatic filtering on changes -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const autoSubmitFields = ['start_date', 'end_date', 'status', 'vehicle_id', 'location_id'];
            
            autoSubmitFields.forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('change', () => {
                        // Show a clean visual loading feedback
                        const button = form.querySelector('button[type="submit"]');
                        if (button) {
                            button.disabled = true;
                            button.innerHTML = `
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Applying...
                            `;
                        }
                        form.submit();
                    });
                }
            });
        });
    </script>
</x-app-layout>
