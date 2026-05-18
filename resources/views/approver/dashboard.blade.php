<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Approver Dashboard Cockpit') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Executive Banner -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                <div class="p-6 text-gray-900 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/60 uppercase tracking-wide">
                                Level {{ auth()->user()->level }} Approver
                            </span>
                            <span class="text-xs text-gray-400 font-semibold">• {{ auth()->user()->email }}</span>
                        </div>
                        <h3 class="text-xl font-black text-slate-800 mt-1.5">Welcome Back, {{ auth()->user()->name }}</h3>
                        <p class="text-xs text-gray-500 font-medium mt-0.5">Manage and authorize industrial fleet bookings.</p>
                    </div>
                    <a href="{{ route('approver.approvals.index') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-150 shadow-sm whitespace-nowrap">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        All Pending Approvals Inbox
                    </a>
                </div>
            </div>

            <!-- Bento Metrics Overview Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Pending Approvals -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex items-center justify-between hover:shadow-md transition duration-200">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block">Awaiting Decision</span>
                        <h4 class="text-3xl font-black text-indigo-600 tracking-tight">{{ $pendingCount }}</h4>
                        <p class="text-xs text-slate-500 font-semibold">Active reviews assigned to you</p>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-indigo-50 border border-indigo-100 rounded-xl flex-shrink-0">
                        <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                </div>

                <!-- Total Approved This Month -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex items-center justify-between hover:shadow-md transition duration-200">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block">Approved (This Month)</span>
                        <h4 class="text-3xl font-black text-emerald-600 tracking-tight">{{ $totalApprovalsThisMonth }}</h4>
                        <p class="text-xs text-slate-500 font-semibold">Authorized booking milestones</p>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-emerald-50 border border-emerald-100 rounded-xl flex-shrink-0">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <!-- Total Rejected This Month -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex items-center justify-between hover:shadow-md transition duration-200">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block">Rejected (This Month)</span>
                        <h4 class="text-3xl font-black text-rose-600 tracking-tight">{{ $totalRejectionsThisMonth }}</h4>
                        <p class="text-xs text-slate-500 font-semibold">Declined fleet requests</p>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-rose-50 border border-rose-100 rounded-xl flex-shrink-0">
                        <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l4-4m0 4l-4-4m9 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Primary Tasks Pipeline (Latest Pending Approvals) -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                <div class="p-6 bg-white border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-black text-slate-800 flex items-center">
                            <span class="inline-block w-2.5 h-2.5 rounded-full bg-indigo-500 mr-2.5 animate-pulse"></span>
                            Primary Actions Pipeline
                        </h3>
                        <p class="text-xs text-slate-400 font-medium mt-0.5">Booking requests currently awaiting your decision level.</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-indigo-100 text-indigo-700 border border-indigo-200 uppercase tracking-wider">
                        {{ $latestPending->count() }} Outstanding
                    </span>
                </div>

                <div class="p-6 bg-white overflow-x-auto">
                    @if ($latestPending->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Booking Code</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Requester</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Route Details</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned Driver / Vehicle</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Schedule</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($latestPending as $approval)
                                    <tr class="hover:bg-indigo-50/20 odd:bg-white even:bg-slate-50/20 transition duration-150">
                                        <!-- Booking Code -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('approver.approvals.show', $approval->id) }}" class="text-xs font-black text-indigo-600 hover:text-indigo-900 block hover:underline">
                                                {{ $approval->booking->booking_code }}
                                            </a>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold bg-slate-100 text-slate-700 border border-slate-200/60 uppercase tracking-wider mt-1">
                                                Level {{ $approval->level }} Approval Required
                                            </span>
                                        </td>

                                        <!-- Requester -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-xs font-bold text-gray-800">{{ $approval->booking->requester->name }}</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">{{ $approval->booking->requester->email }}</div>
                                        </td>

                                        <!-- Route Details -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-xs font-bold text-gray-800 flex items-center">
                                                <span>{{ $approval->booking->origin }}</span>
                                                <svg class="w-3.5 h-3.5 mx-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                                <span>{{ $approval->booking->destination }}</span>
                                            </div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">Purpose: {{ $approval->booking->purpose }}</div>
                                        </td>

                                        <!-- Assigned Vehicle / Driver -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-xs font-bold text-gray-800">
                                                🚘 {{ $approval->booking->vehicle->name }} 
                                                <span class="text-[10px] text-indigo-600 font-mono">({{ $approval->booking->vehicle->plate_number }})</span>
                                            </div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">
                                                👤 Driver: {{ $approval->booking->driver->user->name }}
                                            </div>
                                        </td>

                                        <!-- Schedule -->
                                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-semibold">
                                            <div class="flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                <span>{{ \Carbon\Carbon::parse($approval->booking->start_datetime)->format('d M, H:i') }}</span>
                                            </div>
                                            <div class="text-[10px] text-gray-400 font-normal pl-5">
                                                until {{ \Carbon\Carbon::parse($approval->booking->end_datetime)->format('d M Y, H:i') }}
                                            </div>
                                        </td>

                                        <!-- Action Trigger (Navy themed button) -->
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('approver.approvals.show', $approval->id) }}" class="inline-flex items-center px-3.5 py-1.5 bg-indigo-600 border border-transparent rounded-lg font-bold text-[10px] text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 transition duration-150 shadow-sm">
                                                Review Request
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <!-- Caught Up Empty State -->
                        <div class="text-center py-12 text-slate-500">
                            <div class="inline-flex p-4 bg-slate-50 border border-slate-100 rounded-2xl mb-4">
                                <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-800 mb-0.5">All Caught Up!</h3>
                            <p class="text-xs text-slate-400">There are no pending booking approvals awaiting your level at this moment.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
