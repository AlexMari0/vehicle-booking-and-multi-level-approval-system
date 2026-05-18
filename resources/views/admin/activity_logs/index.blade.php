<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Application Activity Logs') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Search and Multi-Filter Card -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Search & Filter Activities
                    </h3>

                    <form id="activity-log-filter-form" action="{{ route('admin.activity-logs.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                        <!-- Search Box (Span 2) -->
                        <div class="md:col-span-2">
                            <label for="search" class="block text-xs font-semibold text-gray-700 mb-1">Search Logs</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search by action description, booking code, or user name..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                        </div>

                        <!-- Log Category (Span 1) -->
                        <div>
                            <label for="log_name" class="block text-xs font-semibold text-gray-700 mb-1">Log Category</label>
                            <select name="log_name" id="log_name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                                <option value="">-- All Categories --</option>
                                <option value="booking_created" {{ request('log_name') === 'booking_created' ? 'selected' : '' }}>Booking Created</option>
                                <option value="approval" {{ request('log_name') === 'approval' ? 'selected' : '' }}>Approval Milestones</option>
                                <option value="rejection" {{ request('log_name') === 'rejection' ? 'selected' : '' }}>Rejection Milestones</option>
                                <option value="cancellation" {{ request('log_name') === 'cancellation' ? 'selected' : '' }}>Cancellation</option>
                                <option value="completion" {{ request('log_name') === 'completion' ? 'selected' : '' }}>Completion & Release</option>
                            </select>
                        </div>

                        <!-- Date range with explicit labels and inline 'to' separator (Span 2) -->
                        <div class="md:col-span-2">
                            <div class="grid grid-cols-11 gap-2 items-center">
                                <div class="col-span-5">
                                    <label for="start_date" class="block text-xs font-semibold text-gray-700 mb-1">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                                </div>
                                <div class="col-span-1 text-center pt-5 text-xs font-bold text-slate-400 uppercase tracking-widest">
                                    to
                                </div>
                                <div class="col-span-5">
                                    <label for="end_date" class="block text-xs font-semibold text-gray-700 mb-1">End Date</label>
                                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-xs">
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons (Span 5) -->
                        <div class="md:col-span-5 flex justify-end gap-2 pt-2 border-t border-gray-100">
                            <a href="{{ route('admin.activity-logs.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-md font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200 focus:outline-none focus:ring focus:ring-gray-300 transition">
                                Reset
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring focus:ring-indigo-300 transition shadow-sm">
                                Search Logs
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Connected Active Filters Banner -->
            @if (request('search') || request('log_name') || request('start_date') || request('end_date'))
                <div class="bg-indigo-50/45 rounded-2xl border border-slate-200/60 p-4 flex items-center justify-between flex-wrap gap-3 shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black text-indigo-700 bg-indigo-100 uppercase tracking-wider border border-indigo-200">
                            Active Filters
                        </span>
                        <div class="flex flex-wrap gap-2 text-xs font-semibold text-slate-600">
                            @if(request('search'))
                                <span class="bg-white/80 border border-slate-200 px-2.5 py-0.5 rounded-lg shadow-sm">
                                    Keyword: <span class="text-indigo-600 font-bold">"{{ request('search') }}"</span>
                                </span>
                            @endif
                            @if(request('log_name'))
                                <span class="bg-white/80 border border-slate-200 px-2.5 py-0.5 rounded-lg shadow-sm">
                                    Category: <span class="text-indigo-600 font-extrabold uppercase text-[10px]">{{ str_replace('_', ' ', request('log_name')) }}</span>
                                </span>
                            @endif
                            @if(request('start_date') || request('end_date'))
                                <span class="bg-white/80 border border-slate-200 px-2.5 py-0.5 rounded-lg shadow-sm">
                                    Date: <span class="text-indigo-600 font-bold">{{ request('start_date') ?: 'Anytime' }}</span> - <span class="text-indigo-600 font-bold">{{ request('end_date') ?: 'Anytime' }}</span>
                                </span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('admin.activity-logs.index') }}" class="text-[10px] font-black text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/60 px-3 py-1 rounded-lg uppercase tracking-wider transition">
                        Clear All
                    </a>
                </div>
            @endif

            <!-- Activity Logs Table Card -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                <div class="p-6 bg-white overflow-x-auto">
                    @if ($logs->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Timestamp</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actor</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Target / Subject</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($logs as $log)
                                    <tr class="hover:bg-indigo-50/20 odd:bg-white even:bg-slate-50/20 transition duration-150">
                                        <!-- Timestamp -->
                                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-semibold">
                                            {{ $log->created_at->format('d M Y H:i:s') }}
                                            <span class="block text-[10px] text-gray-400 font-normal">
                                                {{ $log->created_at->diffForHumans() }}
                                            </span>
                                        </td>

                                        <!-- Actor - Displays Actual Professional Name -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($log->causer)
                                                <div class="text-sm font-semibold text-gray-900">{{ $log->causer->name }}</div>
                                                <div class="text-xs text-indigo-500 font-bold uppercase tracking-wider mt-0.5">
                                                    {{ $log->causer->role }} (Level {{ $log->causer->level ?? 'N/A' }})
                                                </div>
                                            @else
                                                <span class="text-xs text-gray-400 italic font-semibold">System Auto-triggered</span>
                                            @endif
                                        </td>

                                        <!-- Category - Descriptive and Varied categories -->
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $categoryClasses = [
                                                    'booking_created' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                                    'approval' => 'bg-green-100 text-green-800 border-green-200',
                                                    'rejection' => 'bg-red-100 text-red-800 border-red-200',
                                                    'cancellation' => 'bg-orange-100 text-orange-800 border-orange-200',
                                                    'completion' => 'bg-slate-100 text-slate-800 border-slate-200',
                                                ];
                                                $catClass = $categoryClasses[$log->log_name] ?? 'bg-gray-100 text-gray-800 border-gray-200';
                                                $catLabel = str_replace('_', ' ', $log->log_name ?: 'system');
                                            @endphp
                                            <span class="px-2.5 py-0.5 inline-flex text-[10px] leading-5 font-bold rounded-full border {{ $catClass }} uppercase tracking-wider">
                                                {{ $catLabel }}
                                            </span>
                                        </td>

                                        <!-- Target / Subject - Supplemented with booking code as a direct link -->
                                        <td class="px-6 py-4 whitespace-nowrap font-semibold">
                                            @if ($log->subject_type && $log->subject)
                                                @if (class_basename($log->subject_type) === 'Booking')
                                                    <a href="{{ route('admin.bookings.show', $log->subject->id) }}" class="text-xs font-extrabold text-indigo-600 hover:text-indigo-900 block hover:underline">
                                                        {{ $log->subject->booking_code }}
                                                    </a>
                                                    <span class="text-[9px] text-gray-400 block mt-0.5">Route: {{ $log->subject->origin }} ➔ {{ $log->subject->destination }}</span>
                                                @else
                                                    <div class="text-xs text-gray-700 font-semibold">
                                                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                                    </div>
                                                @endif
                                            @else
                                                @if ($log->subject_type)
                                                    <div class="text-xs text-gray-700 font-semibold">
                                                        {{ class_basename($log->subject_type) }}
                                                    </div>
                                                    <div class="text-[10px] text-gray-400 mt-0.5">
                                                        ID Reference: <span class="font-mono font-bold">{{ $log->subject_id }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-xs text-gray-400">-</span>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $logs->links() }}
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h3 class="text-lg font-bold mb-1">No activity logged</h3>
                            <p class="text-sm">Activities will appear here as bookings and approvals progress.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- Script Block for automatic filtering on changes -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('activity-log-filter-form');
            const autoSubmitFields = ['log_name', 'start_date', 'end_date'];
            
            autoSubmitFields.forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('change', () => {
                        if (form) {
                            form.submit();
                        }
                    });
                }
            });
        });
    </script>
</x-app-layout>
