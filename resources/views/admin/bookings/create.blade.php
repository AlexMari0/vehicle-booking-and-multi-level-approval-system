<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create Booking Request') }}
            </h2>
            <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                &larr; {{ __('Back to List') }}
            </a>
        </div>
    </x-slot>

    <!-- Hidden Predefined Locations Datalist for Autocomplete -->
    <datalist id="predefined-locations">
        @foreach ($locations as $location)
            <option value="{{ $location->name }}"></option>
        @endforeach
    </datalist>

    <div class="py-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-md shadow-sm">
                    <div class="font-semibold text-sm mb-1">Please correct the following errors:</div>
                    <ul class="list-disc list-inside text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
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

            <!-- Booking Creation Form -->
            <form action="{{ route('admin.bookings.store') }}" method="POST" class="bg-white overflow-hidden shadow-md sm:rounded-2xl border border-slate-200/65">
                @csrf
                <div class="p-8 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-bold text-slate-800 mb-6 border-b pb-2 flex items-center">
                        <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        Trip Information
                    </h3>

                    <!-- Origin & Destination Autocomplete Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="origin" class="block text-sm font-semibold text-gray-700 mb-1">Origin Point <span class="text-red-500">*</span></label>
                            <input type="text" name="origin" id="origin" value="{{ old('origin') }}" list="predefined-locations" required placeholder="Search or type origin point..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="destination" class="block text-sm font-semibold text-gray-700 mb-1">Destination Point <span class="text-red-500">*</span></label>
                            <input type="text" name="destination" id="destination" value="{{ old('destination') }}" list="predefined-locations" required placeholder="Search or type destination point..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                    </div>

                    <!-- Date & Time Picker Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="start_datetime" class="block text-sm font-semibold text-gray-700 mb-1">Start Date & Time <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="start_datetime" id="start_datetime" value="{{ old('start_datetime') }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="end_datetime" class="block text-sm font-semibold text-gray-700 mb-1">End Date & Time <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="end_datetime" id="end_datetime" value="{{ old('end_datetime') }}" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div class="mb-8">
                        <label for="purpose" class="block text-sm font-semibold text-gray-700 mb-1">Purpose of Trip <span class="text-red-500">*</span></label>
                        <textarea name="purpose" id="purpose" rows="3" required placeholder="Describe the purpose of this vehicle request..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">{{ old('purpose') }}</textarea>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800 mb-6 border-b pb-2 flex items-center">
                        <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        Resource Assignment
                    </h3>

                    <!-- Vehicle & Driver Assignment Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <label for="vehicle_id" class="block text-sm font-semibold text-gray-700">Select Vehicle <span class="text-red-500">*</span></label>
                                <span id="vehicle-loader" class="hidden">
                                    <svg class="animate-spin h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </div>
                            <select name="vehicle_id" id="vehicle_id" required disabled class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">-- Choose available vehicle --</option>
                            </select>
                            <p id="vehicle-helper" class="text-xs text-slate-400 mt-1">Please enter schedule dates first.</p>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <label for="driver_id" class="block text-sm font-semibold text-gray-700">Select Driver <span class="text-red-500">*</span></label>
                                <span id="driver-loader" class="hidden">
                                    <svg class="animate-spin h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                            </div>
                            <select name="driver_id" id="driver_id" required disabled class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">-- Choose available driver --</option>
                            </select>
                            <p id="driver-helper" class="text-xs text-slate-400 mt-1">Please enter schedule dates first.</p>
                        </div>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800 mb-2 flex items-center">
                        <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Hierarchy Approval Pipeline
                    </h3>
                    <p class="text-xs text-slate-500 font-semibold mb-6">
                        Select the authorized reporting managers to sign off on this trip request. These are pre-filled based on your standard corporate reporting lines.
                    </p>

                    <!-- Approver Chain -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <div>
                            <label for="approver_l1_id" class="block text-sm font-semibold text-gray-700 mb-1">Level 1 Approver (e.g. Supervisor) <span class="text-red-500">*</span></label>
                            <select name="approver_l1_id" id="approver_l1_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">-- Choose Level 1 Approver --</option>
                                @foreach ($approversLevel1 as $approver)
                                    <option value="{{ $approver->id }}" {{ (old('approver_l1_id') == $approver->id || (!old('approver_l1_id') && $loop->first)) ? 'selected' : '' }}>
                                        {{ $approver->name }} ({{ $approver->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="approver_l2_id" class="block text-sm font-semibold text-gray-700 mb-1">Level 2 Approver (e.g. Head of Office) <span class="text-red-500">*</span></label>
                            <select name="approver_l2_id" id="approver_l2_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="">-- Choose Level 2 Approver --</option>
                                @foreach ($approversLevel2 as $approver)
                                    <option value="{{ $approver->id }}" {{ (old('approver_l2_id') == $approver->id || (!old('approver_l2_id') && $loop->first)) ? 'selected' : '' }}>
                                        {{ $approver->name }} ({{ $approver->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <p class="text-xs text-indigo-500 font-semibold mb-8 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        The booking request will require Level 1 approval, then automatically proceed to Level 2 approval.
                    </p>
                </div>

                <!-- Footer / Buttons -->
                <div class="px-8 py-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-100">
                    <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                        Cancel
                    </a>
                    <button type="button" id="review-booking-btn" class="inline-flex items-center px-5 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:from-blue-700 hover:to-indigo-700 focus:outline-none transition shadow-md">
                        Review Booking Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Interactive Booking Summary Modal Overlay -->
    <div id="booking-preview-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">
        <!-- Modal Card -->
        <div class="bg-white rounded-2xl max-w-xl w-full border border-slate-200/65 shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300">
            <!-- Header -->
            <div class="p-6 bg-slate-50 border-b border-slate-100 flex items-center gap-3">
                <div class="p-2.5 bg-indigo-100 text-indigo-600 rounded-xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 00-2 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-800">Review Booking Summary</h3>
                    <p class="text-xs text-slate-400 font-semibold mt-0.5">Please review all parameters before finalizing request submission.</p>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="p-6 space-y-4 max-h-[60vh] overflow-y-auto">
                <div class="grid grid-cols-2 gap-4">
                    <!-- Route Details -->
                    <div class="col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-150/70">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Route / Journey</span>
                        <div class="text-sm font-bold text-slate-800 flex items-center gap-2">
                            <span id="preview-origin" class="font-bold text-indigo-600">Origin</span> 
                            <span class="text-slate-400 font-normal">&rarr;</span> 
                            <span id="preview-destination" class="font-bold text-indigo-600">Destination</span>
                        </div>
                    </div>

                    <!-- Schedule Details -->
                    <div class="col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-155/75">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Schedule Time Window</span>
                        <div class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                            <span id="preview-start-time">Start Time</span> 
                            <span class="text-slate-400 font-bold">&mdash;</span> 
                            <span id="preview-end-time">End Time</span>
                        </div>
                    </div>

                    <!-- Assigned Vehicle -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-150/70">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Selected Vehicle</span>
                        <span id="preview-vehicle" class="text-xs font-bold text-slate-800 block">Vehicle Name</span>
                    </div>

                    <!-- Assigned Driver -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-150/70">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Assigned Driver</span>
                        <span id="preview-driver" class="text-xs font-bold text-slate-800 block">Driver Name</span>
                    </div>

                    <!-- Approvers Chain -->
                    <div class="col-span-2 bg-indigo-50/50 p-4 rounded-xl border border-indigo-100/50">
                        <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider block mb-2">Hierarchy Authorization Pipeline</span>
                        <div class="space-y-2">
                           <div class="flex items-center justify-between text-xs font-semibold">
                               <span class="text-slate-500">Level 1 (Supervisor):</span>
                               <span id="preview-approver-l1" class="text-slate-800 font-bold">L1 Approver</span>
                           </div>
                           <div class="flex items-center justify-between text-xs font-semibold">
                               <span class="text-slate-500">Level 2 (Office Head):</span>
                               <span id="preview-approver-l2" class="text-slate-800 font-bold">L2 Approver</span>
                           </div>
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div class="col-span-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1.5">Purpose of Trip</span>
                        <p id="preview-purpose" class="text-xs text-slate-600 bg-slate-50 p-3 rounded-lg leading-relaxed whitespace-pre-line border border-slate-150/70">Purpose detail...</p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="p-6 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" id="close-preview-btn" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-slate-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none transition">
                    Edit Details
                </button>
                <button type="button" id="confirm-submit-btn" class="inline-flex items-center px-5 py-2 bg-gradient-to-r from-indigo-600 to-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:from-indigo-700 hover:to-blue-700 focus:outline-none transition shadow-md">
                    Confirm & Submit
                </button>
            </div>
        </div>
    </div>

    <!-- JavaScript interaction module -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startInput = document.getElementById('start_datetime');
            const endInput = document.getElementById('end_datetime');
            
            const vehicleSelect = document.getElementById('vehicle_id');
            const driverSelect = document.getElementById('driver_id');
            
            const vehicleLoader = document.getElementById('vehicle-loader');
            const driverLoader = document.getElementById('driver-loader');
            
            const vehicleHelper = document.getElementById('vehicle-helper');
            const driverHelper = document.getElementById('driver-helper');

            const bookingForm = document.querySelector('form');
            const reviewBtn = document.getElementById('review-booking-btn');
            const previewModal = document.getElementById('booking-preview-modal');
            const closePreviewBtn = document.getElementById('close-preview-btn');
            const confirmSubmitBtn = document.getElementById('confirm-submit-btn');

            // Autocomplete inputs & outputs
            const originInput = document.getElementById('origin');
            const destInput = document.getElementById('destination');
            const purposeInput = document.getElementById('purpose');
            const approverL1Select = document.getElementById('approver_l1_id');
            const approverL2Select = document.getElementById('approver_l2_id');

            // Modal fields
            const previewOrigin = document.getElementById('preview-origin');
            const previewDest = document.getElementById('preview-destination');
            const previewStart = document.getElementById('preview-start-time');
            const previewEnd = document.getElementById('preview-end-time');
            const previewVehicle = document.getElementById('preview-vehicle');
            const previewDriver = document.getElementById('preview-driver');
            const previewApp1 = document.getElementById('preview-approver-l1');
            const previewApp2 = document.getElementById('preview-approver-l2');
            const previewPurpose = document.getElementById('preview-purpose');

            function fetchAvailableResources() {
                const startVal = startInput.value;
                const endVal = endInput.value;

                if (!startVal || !endVal) {
                    // Keep disabled
                    vehicleSelect.disabled = true;
                    driverSelect.disabled = true;
                    vehicleSelect.innerHTML = '<option value="">-- Choose available vehicle --</option>';
                    driverSelect.innerHTML = '<option value="">-- Choose available driver --</option>';
                    vehicleHelper.textContent = 'Please enter schedule dates first.';
                    driverHelper.textContent = 'Please enter schedule dates first.';
                    return;
                }

                // Show loading indicators
                vehicleLoader.classList.remove('hidden');
                driverLoader.classList.remove('hidden');
                vehicleSelect.disabled = true;
                driverSelect.disabled = true;
                vehicleHelper.textContent = 'Filtering conflict-free vehicles by selected schedule...';
                driverHelper.textContent = 'Filtering conflict-free drivers by selected schedule...';

                const url = `{{ route('admin.bookings.check-resources') }}?start_datetime=${encodeURIComponent(startVal)}&end_datetime=${encodeURIComponent(endVal)}`;

                fetch(url)
                    .then(res => res.json())
                    .then(data => {
                        // Populate vehicles select
                        vehicleSelect.innerHTML = '<option value="">-- Choose available vehicle --</option>';
                        if (data.vehicles && data.vehicles.length > 0) {
                            data.vehicles.forEach(v => {
                                const opt = document.createElement('option');
                                opt.value = v.id;
                                opt.textContent = v.text;
                                vehicleSelect.appendChild(opt);
                            });
                            vehicleSelect.disabled = false;
                            vehicleHelper.textContent = 'Conflict-free vehicles loaded successfully.';
                        } else {
                            vehicleHelper.textContent = 'No available vehicles found for this schedule.';
                        }

                        // Populate drivers select
                        driverSelect.innerHTML = '<option value="">-- Choose available driver --</option>';
                        if (data.drivers && data.drivers.length > 0) {
                            data.drivers.forEach(d => {
                                const opt = document.createElement('option');
                                opt.value = d.id;
                                opt.textContent = d.text;
                                driverSelect.appendChild(opt);
                            });
                            driverSelect.disabled = false;
                            driverHelper.textContent = 'Conflict-free drivers loaded successfully.';
                        } else {
                            driverHelper.textContent = 'No available drivers found for this schedule.';
                        }
                    })
                    .catch(err => {
                        console.error('Error fetching resources:', err);
                        vehicleHelper.textContent = 'Failed to load available vehicles.';
                        driverHelper.textContent = 'Failed to load available drivers.';
                    })
                    .finally(() => {
                        vehicleLoader.classList.add('hidden');
                        driverLoader.classList.add('hidden');
                    });
            }

            // Attach listeners on dates
            startInput.addEventListener('change', fetchAvailableResources);
            endInput.addEventListener('change', fetchAvailableResources);

            // Preload if old dates exist
            if (startInput.value && endInput.value) {
                fetchAvailableResources();
            }

            // Review Modal handler
            reviewBtn.addEventListener('click', function() {
                // Check native HTML5 validation
                if (!bookingForm.reportValidity()) {
                    return;
                }

                // Fill preview modal fields
                previewOrigin.textContent = originInput.value;
                previewDest.textContent = destInput.value;
                
                // Format start and end times nicely
                const formatDatetime = (dtStr) => {
                    try {
                        const date = new Date(dtStr);
                        return date.toLocaleDateString('en-US', { day: '2-digit', month: 'short', year: 'numeric' }) + ' ' + 
                               date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: false });
                    } catch(e) {
                        return dtStr;
                    }
                };
                previewStart.textContent = formatDatetime(startInput.value);
                previewEnd.textContent = formatDatetime(endInput.value);
                
                previewVehicle.textContent = vehicleSelect.options[vehicleSelect.selectedIndex].text;
                previewDriver.textContent = driverSelect.options[driverSelect.selectedIndex].text;
                previewApp1.textContent = approverL1Select.options[approverL1Select.selectedIndex].text;
                previewApp2.textContent = approverL2Select.options[approverL2Select.selectedIndex].text;
                previewPurpose.textContent = purposeInput.value;

                // Show Modal
                previewModal.classList.remove('hidden');
                // Animate scale up
                setTimeout(() => {
                    previewModal.firstElementChild.classList.remove('scale-95');
                    previewModal.firstElementChild.classList.add('scale-100');
                }, 10);
            });

            // Close Modal handler
            closePreviewBtn.addEventListener('click', function() {
                previewModal.firstElementChild.classList.remove('scale-100');
                previewModal.firstElementChild.classList.add('scale-95');
                setTimeout(() => {
                    previewModal.classList.add('hidden');
                }, 150);
            });

            // Confirm Submit handler
            confirmSubmitBtn.addEventListener('click', function() {
                bookingForm.submit();
            });
        });
    </script>
</x-app-layout>
