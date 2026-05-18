<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Approver Inbox') }}
        </h2>
    </x-slot>

    <div class="pt-3 pb-12 bg-slate-100/70 min-h-screen">
        <div class="w-full px-4 sm:px-6 lg:px-8">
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

            <!-- Tabbed/Sectioned Layout -->
            <div x-data="{ activeTab: 'pending' }" class="space-y-6">
                <!-- Tab headers -->
                <div class="flex border-b border-gray-200">
                    <button @click="activeTab = 'pending'" :class="activeTab === 'pending' ? 'border-indigo-500 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="py-4 px-6 border-b-2 font-medium text-sm transition duration-150 focus:outline-none flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20"></path></svg>
                        Pending Actions 
                        <span class="ml-2 bg-indigo-100 text-indigo-800 text-xs font-semibold px-2 py-0.5 rounded-full">
                            {{ $pendingApprovals->count() }}
                        </span>
                    </button>
                    <button @click="activeTab = 'history'" :class="activeTab === 'history' ? 'border-indigo-500 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="py-4 px-6 border-b-2 font-medium text-sm transition duration-150 focus:outline-none flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Approval History
                        <span class="ml-2 bg-gray-150 text-gray-800 text-xs font-semibold px-2 py-0.5 rounded-full">
                            {{ $historyApprovals->count() }}
                        </span>
                    </button>
                </div>

                <!-- Tab Content: Pending Actions (Redesigned with custom rounded boundaries & shadows) -->
                <div x-show="activeTab === 'pending'" class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                    <div class="p-6 bg-white overflow-x-auto">
                        @if ($pendingApprovals->count() > 0)
                            <table class="min-w-full divide-y divide-slate-100/80">
                                <thead class="bg-slate-50/70">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Booking Code</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Requester</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Vehicle & Driver</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[260px]">Route & Schedule</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Approver Level</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-150/70">
                                    @foreach ($pendingApprovals as $approval)
                                        @php
                                            $booking = $approval->booking;
                                        @endphp
                                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-indigo-50/30 transition duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="text-sm font-bold text-indigo-600 block">
                                                    {{ $booking->booking_code }}
                                                </span>
                                                <span class="text-xs text-gray-400">
                                                    Requested {{ $booking->created_at->diffForHumans() }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-semibold text-gray-900">{{ $booking->requester->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $booking->requester->email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900 font-semibold flex items-center gap-1.5">
                                                    <span>{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</span>
                                                    <span class="text-[10px] text-indigo-600 font-mono bg-indigo-50 border border-indigo-100/50 px-1.5 py-0.5 rounded font-black">
                                                        {{ $booking->vehicle->plate_number }}
                                                    </span>
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">Driver: {{ $booking->driver->user->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 min-w-[260px]">
                                                <div class="text-sm font-bold text-slate-800 flex items-center gap-1.5 flex-wrap">
                                                    <span>{{ $booking->origin }}</span>
                                                    <svg class="w-3.5 h-3.5 text-slate-400 self-center flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                                    <span>{{ $booking->destination }}</span>
                                                </div>
                                                <div class="text-[10px] text-slate-500 font-extrabold uppercase tracking-wide bg-slate-100 border border-slate-200/60 px-2 py-0.5 rounded mt-1.5 w-fit">
                                                    Purpose: {{ $booking->purpose }}
                                                </div>
                                                <div class="text-xs text-slate-450 font-semibold mt-2.5 space-y-1 bg-slate-50/50 border border-slate-100 p-2 rounded-lg">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="text-slate-400 text-[10px] font-normal w-10 uppercase tracking-wide">Start:</span>
                                                        <span>{{ \Carbon\Carbon::parse($booking->start_datetime)->format('d M Y, H:i') }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="text-slate-400 text-[10px] font-normal w-10 uppercase tracking-wide">End:</span>
                                                        <span>{{ \Carbon\Carbon::parse($booking->end_datetime)->format('d M Y, H:i') }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-blue-100 text-blue-800 border border-blue-200 uppercase tracking-wider">
                                                    Level {{ $approval->level }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('approver.approvals.show', $approval->id) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-950 focus:ring focus:ring-indigo-300 transition">
                                                    Review & Decision
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-12 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <h3 class="text-lg font-bold mb-1">Your inbox is empty</h3>
                                <p class="text-sm">There are no vehicle bookings awaiting your approval at this time.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Tab Content: Approval History (Redesigned with custom rounded boundaries & shadows) -->
                <div x-show="activeTab === 'history'" class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                    <div class="p-6 bg-white overflow-x-auto">
                        @if ($historyApprovals->count() > 0)
                            <table class="min-w-full divide-y divide-slate-100/80">
                                <thead class="bg-slate-50/70">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Booking Code</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Requester</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider min-w-[260px]">Route & Schedule</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Your Action</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Action Date</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Overall Status</th>
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-150/70">
                                    @foreach ($historyApprovals as $approval)
                                        @php
                                            $booking = $approval->booking;
                                        @endphp
                                        <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-indigo-50/30 transition duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <a href="{{ route('approver.approvals.show', $approval->id) }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 hover:underline block transition">
                                                    {{ $booking->booking_code }}
                                                </a>
                                                <span class="text-[10px] text-gray-400 font-semibold uppercase">
                                                    Level {{ $approval->level }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-semibold text-gray-900">{{ $booking->requester->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 min-w-[260px]">
                                                <div class="text-xs font-bold text-slate-800 flex items-center gap-1.5 flex-wrap">
                                                    <span>{{ $booking->origin }}</span>
                                                    <svg class="w-3 h-3 text-slate-400 self-center flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                                    <span>{{ $booking->destination }}</span>
                                                </div>
                                                <div class="text-[9px] text-slate-500 font-extrabold uppercase tracking-wide bg-slate-100 border border-slate-200/60 px-1.5 py-0.5 rounded mt-1 w-fit">
                                                    Purpose: {{ $booking->purpose }}
                                                </div>
                                                <div class="text-[10px] text-slate-450 font-semibold mt-2.5 space-y-0.5 bg-slate-50/50 border border-slate-100 p-1.5 rounded-lg">
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-slate-400 text-[9px] font-normal w-8 uppercase">Start:</span>
                                                        <span>{{ \Carbon\Carbon::parse($booking->start_datetime)->format('d M Y, H:i') }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-1">
                                                        <span class="text-slate-400 text-[9px] font-normal w-8 uppercase">End:</span>
                                                        <span>{{ \Carbon\Carbon::parse($booking->end_datetime)->format('d M Y, H:i') }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $actionBadge = $approval->status === 'approved' 
                                                        ? 'bg-green-100 text-green-800 border-green-200' 
                                                        : 'bg-red-100 text-red-800 border-red-200';
                                                @endphp
                                                <span class="px-2.5 py-0.5 inline-flex text-[10px] leading-5 font-extrabold rounded-full border {{ $actionBadge }} uppercase tracking-wider">
                                                    {{ $approval->status }}
                                                </span>
                                                @if ($approval->note)
                                                    <div class="relative group mt-1">
                                                        <span class="block text-[10px] text-slate-400 max-w-[185px] truncate cursor-help">
                                                            "{{ $approval->note }}"
                                                        </span>
                                                        <!-- Premium custom tooltip on hover -->
                                                        <div class="absolute bottom-full left-0 mb-1.5 hidden group-hover:block z-50 bg-slate-900 text-white text-[10px] font-semibold px-2.5 py-1.5 rounded-lg shadow-xl w-64 whitespace-normal leading-relaxed border border-slate-700/50">
                                                            {{ $approval->note }}
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-semibold">
                                                {{ $approval->acted_at ? \Carbon\Carbon::parse($approval->acted_at)->format('d M Y H:i') : '-' }}
                                            </td>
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
                                                <span class="px-2.5 py-0.5 inline-flex text-[10px] leading-5 font-bold rounded-full border {{ $badgeClass }} uppercase tracking-wider">
                                                    {{ str_replace('_', ' ', $booking->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="{{ route('approver.approvals.show', $approval->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded-md text-xs font-bold transition">
                                                    View detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-12 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <h3 class="text-lg font-bold mb-1">No action history</h3>
                                <p class="text-sm">You haven't approved or rejected any booking requests yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
