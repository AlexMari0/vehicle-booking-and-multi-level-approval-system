<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Vehicle Bookings') }}
            </h2>
            <a href="{{ route('admin.bookings.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:from-blue-700 hover:to-indigo-700 active:from-blue-900 active:to-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                {{ __('New Booking') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                $currentSort = request('sort', 'created_at');
                $currentDir = request('direction', 'desc');

                if (!function_exists('getSortLink')) {
                    function getSortLink($column, $currentSort, $currentDir) {
                        $direction = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';
                        return request()->fullUrlWithQuery(['sort' => $column, 'direction' => $direction]);
                    }
                }

                if (!function_exists('getSortIcon')) {
                    function getSortIcon($column, $currentSort, $currentDir) {
                        if ($currentSort !== $column) {
                            return '<svg class="w-3 h-3 text-slate-350 ml-1.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>';
                        }
                        if ($currentDir === 'asc') {
                            return '<svg class="w-3.5 h-3.5 text-indigo-600 ml-1.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"></path></svg>';
                        }
                        return '<svg class="w-3.5 h-3.5 text-indigo-600 ml-1.5 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>';
                    }
                }
            @endphp

            <!-- Filters (Redesigned as clean premium card with advanced fields) -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden mb-6">
                <div class="p-6 bg-white">
                    <form action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                        <div class="lg:col-span-2">
                            <label for="search" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Search</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Search code, origin, destination..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                        </div>
                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                            <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="partially_approved" {{ request('status') === 'partially_approved' ? 'selected' : '' }}>Partially Approved</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label for="driver_id" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Driver</label>
                            <select name="driver_id" id="driver_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                                <option value="">All Drivers</option>
                                @foreach ($drivers as $d)
                                    <option value="{{ $d->id }}" {{ request('driver_id') == $d->id ? 'selected' : '' }}>{{ $d->user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="start_date" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Start Date</label>
                            <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                        </div>
                        <div class="lg:col-span-2">
                            <label for="end_date" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">End Date</label>
                            <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                        </div>
                        <div class="lg:col-span-3 flex justify-end items-end gap-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none transition shadow-sm h-10">
                                Apply Filters
                            </button>
                            @if (request()->filled('search') || request()->filled('status') || request()->filled('driver_id') || request()->filled('start_date') || request()->filled('end_date'))
                                <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-350 active:bg-gray-300 focus:outline-none transition h-10">
                                    Clear Filters
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Bookings List Table (Redesigned with custom rounded boundaries & shadows) -->
            <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] overflow-hidden">
                <div class="p-6 bg-white overflow-x-auto">
                    @if ($bookings->count() > 0)
                        <table class="min-w-full divide-y divide-slate-100/80">
                            <thead class="bg-slate-50/70">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        <a href="{{ getSortLink('booking_code', $currentSort, $currentDir) }}" class="hover:text-indigo-600 transition flex items-center">
                                            Booking Code {!! getSortIcon('booking_code', $currentSort, $currentDir) !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        <a href="{{ getSortLink('vehicle', $currentSort, $currentDir) }}" class="hover:text-indigo-600 transition flex items-center">
                                            Vehicle {!! getSortIcon('vehicle', $currentSort, $currentDir) !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        <a href="{{ getSortLink('driver', $currentSort, $currentDir) }}" class="hover:text-indigo-600 transition flex items-center">
                                            Driver {!! getSortIcon('driver', $currentSort, $currentDir) !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        <a href="{{ getSortLink('origin', $currentSort, $currentDir) }}" class="hover:text-indigo-600 transition flex items-center">
                                            Route {!! getSortIcon('origin', $currentSort, $currentDir) !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        <a href="{{ getSortLink('start_datetime', $currentSort, $currentDir) }}" class="hover:text-indigo-600 transition flex items-center">
                                            Schedule {!! getSortIcon('start_datetime', $currentSort, $currentDir) !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        <a href="{{ getSortLink('status', $currentSort, $currentDir) }}" class="hover:text-indigo-600 transition flex items-center">
                                            Status {!! getSortIcon('status', $currentSort, $currentDir) !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-150/70">
                                @foreach ($bookings as $booking)
                                    <tr class="odd:bg-white even:bg-slate-50/40 hover:bg-indigo-50/30 transition duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-bold text-indigo-600 block">
                                                {{ $booking->booking_code }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</div>
                                            <div class="text-xs text-gray-500">Plate: {{ $booking->vehicle->plate_number }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 font-semibold">{{ $booking->driver->user->name }}</div>
                                            <div class="text-xs text-gray-500">License: {{ $booking->driver->license_number }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-slate-800 flex items-center gap-1.5">
                                                {{ $booking->origin }} <span class="text-slate-400 font-normal">&rarr;</span> {{ $booking->destination }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-xs text-slate-500 font-semibold flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                                                {{ \Carbon\Carbon::parse($booking->start_datetime)->format('d M Y H:i') }} &mdash; {{ \Carbon\Carbon::parse($booking->end_datetime)->format('d M Y H:i') }}
                                            </div>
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
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full border {{ $badgeClass }}">
                                                {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1 rounded-md text-xs font-bold transition">
                                                    Details
                                                </a>
                                                @if (in_array($booking->status, ['pending', 'partially_approved']))
                                                    <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md text-xs font-bold transition">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            {{ $bookings->links() }}
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <h3 class="text-lg font-bold mb-1">No bookings found</h3>
                            <p class="text-sm">Get started by creating a new vehicle booking request.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
