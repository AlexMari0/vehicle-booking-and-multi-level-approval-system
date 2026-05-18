<nav x-data="{ open: false }" class="bg-white border-b border-gray-200/60 shadow-[0_2px_8px_rgba(0,0,0,0.03)] sticky top-0 z-40 w-full">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-14">
            
            <!-- Left: Logo -->
            <div class="flex items-center shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <x-application-logo class="block h-8 w-auto text-gray-800" />
                </a>
            </div>

            <!-- Center: Navigation Links (Desktop - Tighter gap, bolder contrasting active state) -->
            <div class="hidden sm:flex items-center gap-1">
                <!-- Dashboard Link -->
                @php
                    $isDashboardActive = request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('approver.dashboard');
                @endphp
                <a href="{{ route('dashboard') }}" class="{{ $isDashboardActive ? 'text-blue-700 bg-blue-50/80 font-bold border border-blue-100/50 shadow-[0_1px_2px_rgba(30,58,138,0.05)] px-3.5 py-1.5 rounded-full text-sm transition duration-150' : 'text-gray-600 hover:text-blue-600 font-medium px-3.5 py-1.5 rounded-full text-sm transition duration-150' }}">
                    {{ __('Dashboard') }}
                </a>

                @if(auth()->user()->role === 'admin')
                    <!-- Bookings Link -->
                    @php $isBookingsActive = request()->routeIs('admin.bookings.*'); @endphp
                    <a href="{{ route('admin.bookings.index') }}" class="{{ $isBookingsActive ? 'text-blue-700 bg-blue-50/80 font-bold border border-blue-100/50 shadow-[0_1px_2px_rgba(30,58,138,0.05)] px-3.5 py-1.5 rounded-full text-sm transition duration-150' : 'text-gray-600 hover:text-blue-600 font-medium px-3.5 py-1.5 rounded-full text-sm transition duration-150' }}">
                        {{ __('Bookings') }}
                    </a>

                    <!-- Reports Link -->
                    @php $isReportsActive = request()->routeIs('admin.reports.*'); @endphp
                    <a href="{{ route('admin.reports.index') }}" class="{{ $isReportsActive ? 'text-blue-700 bg-blue-50/80 font-bold border border-blue-100/50 shadow-[0_1px_2px_rgba(30,58,138,0.05)] px-3.5 py-1.5 rounded-full text-sm transition duration-150' : 'text-gray-600 hover:text-blue-600 font-medium px-3.5 py-1.5 rounded-full text-sm transition duration-150' }}">
                        {{ __('Reports') }}
                    </a>

                    <!-- Activity Logs Link -->
                    @php $isLogsActive = request()->routeIs('admin.activity-logs.*'); @endphp
                    <a href="{{ route('admin.activity-logs.index') }}" class="{{ $isLogsActive ? 'text-blue-700 bg-blue-50/80 font-bold border border-blue-100/50 shadow-[0_1px_2px_rgba(30,58,138,0.05)] px-3.5 py-1.5 rounded-full text-sm transition duration-150' : 'text-gray-600 hover:text-blue-600 font-medium px-3.5 py-1.5 rounded-full text-sm transition duration-150' }}">
                        {{ __('Activity Logs') }}
                    </a>
                @endif

                @if(auth()->user()->role === 'approver')
                    <!-- Pending Approvals Link -->
                    @php $isApprovalsActive = request()->routeIs('approver.approvals.*'); @endphp
                    <a href="{{ route('approver.approvals.index') }}" class="{{ $isApprovalsActive ? 'text-blue-700 bg-blue-50/80 font-bold border border-blue-100/50 shadow-[0_1px_2px_rgba(30,58,138,0.05)] px-3.5 py-1.5 rounded-full text-sm transition duration-150' : 'text-gray-600 hover:text-blue-600 font-medium px-3.5 py-1.5 rounded-full text-sm transition duration-150' }}">
                        {{ __('Pending Approvals') }}
                    </a>
                @endif
            </div>

            <!-- Right: Subtle User Button (Desktop - Slate-gray theme) -->
            <div class="hidden sm:flex items-center">
                <div class="relative" x-data="{ dropdownOpen: false }">
                    <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="flex items-center gap-2 px-4 py-1.5 bg-slate-50 border border-slate-200/60 hover:bg-slate-100 hover:text-slate-900 text-slate-700 rounded-full shadow-[0_1px_2px_rgba(0,0,0,0.04)] transition duration-200 focus:outline-none">
                        <span class="text-sm font-semibold tracking-wide">{{ Auth::user()->name }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{'rotate-180': dropdownOpen}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown Panel -->
                    <div x-show="dropdownOpen" 
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl py-2 z-50 origin-top-right"
                         style="display: none;">
                        
                        <div class="px-4 py-2.5 border-b border-gray-50/80">
                            <div class="text-[10px] font-bold text-blue-600 uppercase tracking-widest">
                                {{ auth()->user()->role === 'admin' ? 'System Admin' : 'Supervisor L' . auth()->user()->level }}
                            </div>
                            <div class="text-sm font-bold text-gray-900 mt-0.5">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-gray-500 truncate mt-0.5">{{ Auth::user()->email }}</div>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-blue-600 font-medium transition duration-150">
                            {{ __('Profile Settings') }}
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-medium transition duration-150">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-full text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile Full-Width Expanded Drawer) -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="sm:hidden bg-white border-t border-gray-100" 
         style="display: none;">
        
        <div class="px-4 py-3 space-y-1">
            <!-- Nav Links -->
            <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 rounded-full text-sm font-medium transition {{ $isDashboardActive ? 'text-blue-700 bg-blue-50 font-bold border border-blue-100/50' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                {{ __('Dashboard') }}
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-2.5 rounded-full text-sm font-medium transition {{ $isBookingsActive ? 'text-blue-700 bg-blue-50 font-bold border border-blue-100/50' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                    {{ __('Bookings') }}
                </a>
                <a href="{{ route('admin.reports.index') }}" class="block px-4 py-2.5 rounded-full text-sm font-medium transition {{ $isReportsActive ? 'text-blue-700 bg-blue-50 font-bold border border-blue-100/50' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                    {{ __('Reports') }}
                </a>
                <a href="{{ route('admin.activity-logs.index') }}" class="block px-4 py-2.5 rounded-full text-sm font-medium transition {{ $isLogsActive ? 'text-blue-700 bg-blue-50 font-bold border border-blue-100/50' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                    {{ __('Activity Logs') }}
                </a>
            @endif

            @if(auth()->user()->role === 'approver')
                <a href="{{ route('approver.approvals.index') }}" class="block px-4 py-2.5 rounded-full text-sm font-medium transition {{ $isApprovalsActive ? 'text-blue-700 bg-blue-50 font-bold border border-blue-100/50' : 'text-gray-600 hover:text-blue-600 hover:bg-gray-50' }}">
                    {{ __('Pending Approvals') }}
                </a>
            @endif

            <!-- Divider -->
            <div class="border-t border-gray-100 my-2 pt-2"></div>

            <!-- User Info / Profile -->
            <div class="px-4 py-2">
                <div class="text-xs font-bold text-blue-600 uppercase tracking-widest">
                    {{ auth()->user()->role === 'admin' ? 'System Admin' : 'Supervisor L' . auth()->user()->level }}
                </div>
                <div class="text-sm font-bold text-gray-900 mt-0.5">{{ Auth::user()->name }}</div>
                <div class="text-xs text-gray-500 truncate mt-0.5">{{ Auth::user()->email }}</div>
            </div>

            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 rounded-full text-sm font-medium text-gray-600 hover:text-blue-600 hover:bg-gray-50 transition">
                {{ __('Profile Settings') }}
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left block px-4 py-2.5 rounded-full text-sm font-medium text-red-600 hover:bg-red-50 transition">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>
</nav>
