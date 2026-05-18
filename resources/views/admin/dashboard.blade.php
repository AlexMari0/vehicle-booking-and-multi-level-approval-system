<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 leading-tight tracking-tight">
                    {{ __('Administrator Cockpit') }}
                </h2>
                <p class="text-xs text-slate-500 mt-1">Real-time mining fleet logistics, bookings tracking, and fuel analytics.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                    <span class="w-1.5 h-1.5 bg-indigo-600 rounded-full mr-1.5 animate-ping"></span>
                    Live Data System
                </span>
            </div>
        </div>
    </x-slot>

    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <div class="pt-6 pb-12 bg-slate-100/70 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Statistics Widgets (Redesigned as clean white cards with high-contrast distinct borders) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Total Bookings Widget -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 relative group transition duration-300 hover:shadow-[0_8px_24px_-4px_rgba(0,0,0,0.07)] hover:scale-[1.01]">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-slate-400 font-extrabold uppercase tracking-widest text-[10px] block mb-1">Bookings This Month</span>
                            <h3 class="text-4xl font-black text-slate-800 tracking-tight">{{ $totalBookingsThisMonth }}</h3>
                        </div>
                        <div class="p-3 bg-indigo-50 text-indigo-600 rounded-2xl transition-colors duration-300 group-hover:bg-indigo-100">
                            <!-- Calendar Icon -->
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>
                    <p class="text-slate-400 text-xs mt-5 font-semibold flex items-center">
                        <span class="bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-full mr-2">Monthly Volume</span>
                        Updated just now
                    </p>
                </div>

                <!-- Pending Approvals Widget -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 relative group transition duration-300 hover:shadow-[0_8px_24px_-4px_rgba(0,0,0,0.07)] hover:scale-[1.01]">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-slate-400 font-extrabold uppercase tracking-widest text-[10px] block mb-1">Pending Approvals</span>
                            <h3 class="text-4xl font-black text-slate-800 tracking-tight">{{ $pendingApprovalsCount }}</h3>
                        </div>
                        <div class="p-3 bg-amber-50 text-amber-600 rounded-2xl transition-colors duration-300 group-hover:bg-amber-100">
                            <!-- Exclamation Icon -->
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>
                    <p class="text-slate-400 text-xs mt-5 font-semibold flex items-center">
                        @if ($pendingApprovalsCount > 0)
                            <span class="bg-amber-50 text-amber-700 px-2.5 py-0.5 rounded-full mr-2 animate-pulse font-bold">Action Required</span>
                        @else
                            <span class="bg-slate-50 text-slate-600 px-2.5 py-0.5 rounded-full mr-2">Inbox Clear</span>
                        @endif
                        Awaiting response
                    </p>
                </div>

                <!-- Available Vehicles Widget -->
                <div class="bg-white rounded-2xl border border-slate-200/65 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 relative group transition duration-300 hover:shadow-[0_8px_24px_-4px_rgba(0,0,0,0.07)] hover:scale-[1.01] sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-slate-400 font-extrabold uppercase tracking-widest text-[10px] block mb-1">Vehicles Available</span>
                            <h3 class="text-4xl font-black text-slate-800 tracking-tight">{{ $availableVehiclesCount }}</h3>
                        </div>
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-2xl transition-colors duration-300 group-hover:bg-emerald-100">
                            <!-- Truck/Vehicle Icon -->
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7h-3v3h3V7z"></path></svg>
                        </div>
                    </div>
                    <p class="text-slate-400 text-xs mt-5 font-semibold flex items-center">
                        <span class="bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full mr-2 font-bold">Ready to Assign</span>
                        In vehicle pool
                    </p>
                </div>
            </div>

            <!-- Charts Grid Row 1 (Emphasized crisp card shadow & borders) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Bookings Bar Chart -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/60 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex flex-col justify-between min-h-[460px]">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-base font-bold text-slate-800 flex items-center tracking-tight">
                                <span class="p-2 bg-indigo-50 rounded-lg text-indigo-600 mr-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                </span>
                                Daily Booking Frequency
                            </h3>
                            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 border border-indigo-150 px-2.5 py-0.5 rounded-full uppercase tracking-wider">30-day window</span>
                        </div>
                        <p class="text-xs text-slate-400 pl-13">Daily breakdown of booking requests generated across mine operations.</p>
                    </div>
                    <div id="bookings-chart" class="w-full h-80 min-h-[320px] mt-6 relative">
                        <!-- Skeleton Pulse Loader -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center space-y-3 bg-white z-20">
                            <svg class="animate-spin h-8 w-8 text-indigo-500" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest animate-pulse">Assembling booking charts...</span>
                        </div>
                    </div>
                </div>

                <!-- Vehicle Doughnut Chart -->
                <div class="bg-white rounded-2xl border border-slate-200/60 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex flex-col justify-between min-h-[460px]">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-base font-bold text-slate-800 flex items-center tracking-tight">
                                <span class="p-2 bg-indigo-50 rounded-lg text-indigo-600 mr-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                                </span>
                                Vehicle Share by Type
                            </h3>
                        </div>
                        <p class="text-xs text-slate-400 pl-13">Proportion of passenger vs cargo haulage pools.</p>
                    </div>
                    <div id="vehicles-chart" class="w-full h-80 min-h-[320px] mt-6 relative flex items-center justify-center">
                        <!-- Skeleton Pulse Loader -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center space-y-3 bg-white z-20">
                            <svg class="animate-spin h-8 w-8 text-indigo-500" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest animate-pulse">Calculating fleet shares...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Grid Row 2 -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-[0_2px_12px_-3px_rgba(0,0,0,0.04)] p-6 flex flex-col justify-between min-h-[460px]">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="text-base font-bold text-slate-800 flex items-center tracking-tight">
                            <span class="p-2 bg-indigo-50 rounded-lg text-indigo-600 mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </span>
                            Fuel Consumption Volatility
                        </h3>
                        <span class="text-[10px] font-bold text-red-600 bg-red-50 border border-red-150 px-2.5 py-0.5 rounded-full uppercase tracking-wider">Usage litrage</span>
                    </div>
                    <p class="text-xs text-slate-400 pl-13">Total fuel liters logged across fleet assets (Last 30 Days).</p>
                </div>
                <div id="fuel-chart" class="w-full h-80 min-h-[320px] mt-6 relative">
                    <!-- Skeleton Pulse Loader -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center space-y-3 bg-white z-20">
                        <svg class="animate-spin h-8 w-8 text-indigo-500" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest animate-pulse">Mapping volatility values...</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Script to Load Charts from JSON endpoint -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch("{{ route('admin.dashboard.chart-data') }}")
                .then(response => response.json())
                .then(data => {
                    // 1. Bookings Daily Bar Chart
                    var bookingsOptions = {
                        series: [{
                            name: 'Bookings Created',
                            data: data.bookings.data
                        }],
                        chart: {
                            type: 'bar',
                            height: 320,
                            toolbar: { show: false },
                            zoom: { enabled: false },
                            fontFamily: 'Inter, sans-serif'
                        },
                        colors: ['#4f46e5'],
                        plotOptions: {
                            bar: {
                                borderRadius: 6,
                                horizontal: false,
                                columnWidth: '45%',
                            }
                        },
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shade: 'light',
                                type: 'vertical',
                                shadeIntensity: 0.1,
                                gradientToColors: ['#6366f1'],
                                opacityFrom: 0.85,
                                opacityTo: 0.95,
                                stops: [0, 100]
                            }
                        },
                        dataLabels: { enabled: false },
                        xaxis: {
                            categories: data.bookings.labels,
                            labels: {
                                style: { colors: '#94a3b8', fontSize: '10px', fontWeight: 500 }
                            },
                            axisBorder: { show: false },
                            axisTicks: { show: false }
                        },
                        yaxis: {
                            labels: {
                                style: { colors: '#94a3b8', fontSize: '10px', fontWeight: 500 }
                            }
                        },
                        grid: {
                            borderColor: '#f1f5f9',
                            strokeDashArray: 5,
                            xaxis: { lines: { show: false } }
                        },
                        tooltip: {
                            theme: 'light',
                            y: {
                                formatter: function (val) {
                                    return val + " booking(s)";
                                }
                            }
                        }
                    };
                    document.getElementById('bookings-chart').innerHTML = '';
                    var bookingsChart = new ApexCharts(document.querySelector("#bookings-chart"), bookingsOptions);
                    bookingsChart.render();

                    // 2. Vehicles Doughnut Chart
                    var vehiclesOptions = {
                        series: data.vehicles.data,
                        chart: {
                            type: 'donut',
                            height: 320,
                            fontFamily: 'Inter, sans-serif'
                        },
                        labels: data.vehicles.labels,
                        colors: ['#4f46e5', '#10b981'],
                        stroke: {
                            width: 2,
                            colors: ['#ffffff']
                        },
                        plotOptions: {
                            pie: {
                                donut: {
                                    size: '72%',
                                    labels: {
                                        show: true,
                                        name: {
                                            show: true,
                                            fontSize: '13px',
                                            fontWeight: 600,
                                            color: '#64748b',
                                            offsetY: -8
                                        },
                                        value: {
                                            show: true,
                                            fontSize: '24px',
                                            fontWeight: 800,
                                            color: '#1e293b',
                                            offsetY: 6,
                                            formatter: function (val) {
                                                return val;
                                            }
                                        },
                                        total: {
                                            show: true,
                                            showAlways: true,
                                            label: 'Total Trips',
                                            fontWeight: 600,
                                            color: '#94a3b8',
                                            formatter: function (w) {
                                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                            }
                                        }
                                    }
                                }
                            }
                        },
                        legend: {
                            position: 'bottom',
                            fontSize: '11px',
                            fontWeight: 500,
                            labels: { colors: '#64748b' },
                            markers: { radius: 12, width: 8, height: 8 }
                        },
                        tooltip: {
                            theme: 'light'
                        }
                    };
                    document.getElementById('vehicles-chart').innerHTML = '';
                    var vehiclesChart = new ApexCharts(document.querySelector("#vehicles-chart"), vehiclesOptions);
                    vehiclesChart.render();

                    // 3. Fuel Smooth Area Chart with Gradient
                    var fuelOptions = {
                        series: [{
                            name: 'Fuel Consumption',
                            data: data.fuel.data
                        }],
                        chart: {
                            type: 'area',
                            height: 320,
                            toolbar: { show: false },
                            zoom: { enabled: false },
                            fontFamily: 'Inter, sans-serif'
                        },
                        colors: ['#ef4444'],
                        fill: {
                            type: 'gradient',
                            gradient: {
                                shadeIntensity: 1,
                                opacityFrom: 0.35,
                                opacityTo: 0.03,
                                stops: [0, 90, 100]
                            }
                        },
                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },
                        dataLabels: { enabled: false },
                        xaxis: {
                            categories: data.fuel.labels,
                            labels: {
                                style: { colors: '#94a3b8', fontSize: '10px', fontWeight: 500 }
                            },
                            axisBorder: { show: false },
                            axisTicks: { show: false }
                        },
                        yaxis: {
                            labels: {
                                style: { colors: '#94a3b8', fontSize: '10px', fontWeight: 500 }
                            }
                        },
                        grid: {
                            borderColor: '#f1f5f9',
                            strokeDashArray: 5,
                            xaxis: { lines: { show: false } }
                        },
                        tooltip: {
                            theme: 'light',
                            y: {
                                formatter: function (val) {
                                    return val + " Liters";
                                }
                            }
                        }
                    };
                    document.getElementById('fuel-chart').innerHTML = '';
                    var fuelChart = new ApexCharts(document.querySelector("#fuel-chart"), fuelOptions);
                    fuelChart.render();
                })
                .catch(error => {
                    console.error("Failed to load charts:", error);
                    document.querySelectorAll('[id$="-chart"]').forEach(el => {
                        el.innerHTML = '<div class="flex items-center justify-center h-full text-xs font-bold text-red-500 uppercase tracking-widest">Error loading telemetry datasets</div>';
                    });
                });
        });
    </script>
</x-app-layout>
