<x-app-layout>

    <body class="bg-gray-900 text-gray-200">
        <div class="flex flex-col lg:flex-row min-h-screen">
            {{-- Include Sidebar Component --}}
            <x-sidebar />

            {{-- Main Content --}}
            <div class="flex-1 p-4 lg:p-8">
                {{-- Sidebar Open Button --}}
                <button id="open-sidebar"
                    class="mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors lg:hidden">
                    <i data-lucide="menu" class="h-4 w-4"></i>
                </button>

                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-8">
                    <div>
                        <h2 id="page-title" class="text-2xl lg:text-3xl font-bold text-gray-200">Reports</h2>
                        <p id="page-description" class="text-gray-400 mt-1">View KPIs, charts, and tables for users,
                            invoices, and shops</p>
                    </div>
                </div>

                <div class="mb-6">
                    <div class="flex flex-wrap space-x-0 md:space-x-4 border-b border-gray-700 pb-2">
                        @php
                            $type = request('type', 'user');
                            $filter = request('filter', 'all'); // Set default filter to 'all'
                        @endphp
                        <a href="{{ route('admin.report', ['type' => 'user']) }}"
                            class="px-4 py-2 rounded-t-lg mb-2 md:mb-0 {{ $type === 'user' ? 'bg-blue-900 text-blue-300' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                            User Reports
                        </a>
                        <a href="{{ route('admin.report', ['type' => 'invoice']) }}"
                            class="px-4 py-2 rounded-t-lg mb-2 md:mb-0 {{ $type === 'invoice' ? 'bg-blue-900 text-blue-300' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                            Invoice Reports
                        </a>
                        <a href="{{ route('admin.report', ['type' => 'shop']) }}"
                            class="px-4 py-2 rounded-t-lg {{ $type === 'shop' ? 'bg-blue-900 text-blue-300' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                            Shop Reports
                        </a>
                    </div>
                </div>
                <div>
                    @if ($type === 'user')
                        <div class="flex flex-col md:flex-row items-center justify-end mb-4 gap-4">
                            <form id="user-filter-form" method="get" action="{{ route('admin.report') }}">
                                <input type="hidden" name="type" value="user">
                                <select name="filter" id="user-filter-select"
                                    class="bg-gray-800 border border-gray-700 text-gray-200 rounded-lg px-3 py-2">
                                    <option value="daily" {{ $filter === 'daily' ? 'selected' : '' }}>Daily</option>
                                    <option value="monthly" {{ $filter === 'monthly' ? 'selected' : '' }}>Monthly
                                    </option>
                                    <option value="yearly" {{ $filter === 'yearly' ? 'selected' : '' }}>Yearly</option>
                                    <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>All Time</option>
                                </select>
                            </form>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Total Active Users</div>
                                <div class="text-xl font-bold text-blue-300">{{ $data['kpis']['total_active_users'] }}
                                </div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Total Invoices Handled</div>
                                <div class="text-xl font-bold text-blue-300">
                                    {{ $data['kpis']['total_invoices_handled'] }}</div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Total Revenue</div>
                                <div class="text-xl font-bold text-blue-300">Rs
                                    {{ number_format($data['kpis']['total_revenue']) }}</div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Top User</div>
                                <div class="text-xl font-bold text-blue-300">{{ $data['kpis']['top_user'] }}</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Revenue by User (Bar)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="userRevenueBar" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Revenue % by User (Pie)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="userRevenuePie" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Invoices per User (Line)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="userInvoicesLine" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="mb-6">
                            <div class="font-semibold mb-2 text-gray-200">User Table</div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-gray-800 rounded-lg border border-gray-700 text-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2 text-left">User Name</th>
                                            <th class="px-4 py-2 text-left"># Invoices</th>
                                            <th class="px-4 py-2 text-left">Total Revenue</th>
                                            <th class="px-4 py-2 text-left">Avg Invoice Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data['table'] as $row)
                                            <tr class="border-b border-gray-700">
                                                <td class="px-4 py-2">{{ $row['name'] }}</td>
                                                <td class="px-4 py-2">{{ $row['invoices'] }}</td>
                                                <td class="px-4 py-2">Rs {{ number_format($row['revenue']) }}</td>
                                                <td class="px-4 py-2">Rs {{ number_format($row['avg_invoice']) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @elseif ($type === 'invoice')
                        <div class="flex flex-col md:flex-row items-center justify-end mb-4 gap-4">
                            <form id="invoice-filter-form" method="get" action="{{ route('admin.report') }}">
                                <input type="hidden" name="type" value="invoice">
                                <select name="filter" id="invoice-filter-select"
                                    class="bg-gray-800 border border-gray-700 text-gray-200 rounded-lg px-3 py-2">
                                    <option value="daily" {{ $filter === 'daily' ? 'selected' : '' }}>Daily</option>
                                    <option value="monthly" {{ $filter === 'monthly' ? 'selected' : '' }}>Monthly
                                    </option>
                                    <option value="yearly" {{ $filter === 'yearly' ? 'selected' : '' }}>Yearly</option>
                                    <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>All Time</option>
                                </select>
                            </form>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-6 mb-6">
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Total Invoices</div>
                                <div class="text-xl font-bold text-blue-300">{{ $data['kpis']['total_invoices'] }}
                                </div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Total Revenue</div>
                                <div class="text-xl font-bold text-blue-300">Rs
                                    {{ number_format($data['kpis']['total_revenue']) }}</div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Total Gross Revenue</div>
                                <div class="text-xl font-bold text-blue-300">Rs
                                    {{ number_format($data['kpis']['gross_revenue']) }}</div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Net Revenue</div>
                                <div class="text-xl font-bold text-blue-300">Rs
                                    {{ number_format($data['kpis']['net_revenue']) }}</div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Avg Invoice Value</div>
                                <div class="text-xl font-bold text-blue-300">Rs
                                    {{ number_format($data['kpis']['avg_invoice_value'], 2) }}</div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Top Invoice</div>
                                <div class="text-xl font-bold text-blue-300">{{ $data['kpis']['top_invoice'] }}</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Revenue Trend (Line)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="invoiceRevenueLine" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                            {{-- Replace Bar chart with Pie chart --}}
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Invoices Status (Pie)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="invoiceStatusPie" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Invoices by User/Shop (Bar)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="invoiceUserShopBar" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="mb-6">
                            <div class="font-semibold mb-2 text-gray-200">Invoice Table</div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-gray-800 rounded-lg border border-gray-700 text-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2 text-left">Invoice ID</th>
                                            <th class="px-4 py-2 text-left">User Name</th>
                                            <th class="px-4 py-2 text-left">Shop Name</th>
                                            <th class="px-4 py-2 text-left">Date</th>
                                            <th class="px-4 py-2 text-left">Status</th>
                                            <th class="px-4 py-2 text-left">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data['table'] as $row)
                                            <tr class="border-b border-gray-700">
                                                <td class="px-4 py-2">{{ $row['id'] }}</td>
                                                <td class="px-4 py-2">{{ $row['user'] }}</td>
                                                <td class="px-4 py-2">{{ $row['shop'] }}</td>
                                                <td class="px-4 py-2">{{ $row['date'] }}</td>
                                                <td class="px-4 py-2">{{ $row['status'] }}</td>
                                                <td class="px-4 py-2">Rs {{ number_format($row['total']) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="mt-4">
                                    {{ $data['table']->links() }}
                                </div>
                            </div>
                        </div>
                    @elseif ($type === 'shop')
                        <div class="flex flex-col md:flex-row items-center justify-end mb-4 gap-4">
                            <form id="shop-filter-form" method="get" action="{{ route('admin.report') }}">
                                <input type="hidden" name="type" value="shop">
                                <select name="filter" id="shop-filter-select"
                                    class="bg-gray-800 border border-gray-700 text-gray-200 rounded-lg px-3 py-2">
                                    <option value="daily" {{ $filter === 'daily' ? 'selected' : '' }}>Daily</option>
                                    <option value="monthly" {{ $filter === 'monthly' ? 'selected' : '' }}>Monthly
                                    </option>
                                    <option value="yearly" {{ $filter === 'yearly' ? 'selected' : '' }}>Yearly
                                    </option>
                                    <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>All Time</option>
                                </select>
                            </form>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Total Active Shops</div>
                                <div class="text-xl font-bold text-blue-300">{{ $data['kpis']['total_active_shops'] }}
                                </div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Total Invoices</div>
                                <div class="text-xl font-bold text-blue-300">{{ $data['kpis']['total_invoices'] }}
                                </div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Gross Revenue</div>
                                <div class="text-xl font-bold text-blue-300">Rs
                                    {{ number_format($data['kpis']['gross_revenue']) }}</div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Net Revenue</div>
                                <div class="text-xl font-bold text-blue-300">Rs
                                    {{ number_format($data['kpis']['net_revenue']) }}</div>
                            </div>
                            <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                                <div class="text-gray-400 text-xs">Top Shop</div>
                                <div class="text-xl font-bold text-blue-300">{{ $data['kpis']['top_shop'] }}</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Top 10 Shops by Revenue (Bar)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="shopRevenueBar" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Top 5 Shops Revenue Share (Pie)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="shopRevenuePie" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                            <div class="bg-gray-800 rounded-lg border border-gray-700 p-4">
                                <div class="font-semibold mb-2 text-gray-200">Invoices by Period (Bar)</div>
                                <div class="overflow-x-auto">
                                    <canvas id="shopInvoicesBar" class="bg-gray-900 rounded"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="mb-6">
                            <div class="font-semibold mb-2 text-gray-200">Shop Table</div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-gray-800 rounded-lg border border-gray-700 text-gray-200">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2 text-left">Shop Name</th>
                                            <th class="px-4 py-2 text-left"># Invoices</th>
                                            <th class="px-4 py-2 text-left">Gross Revenue</th>
                                            <th class="px-4 py-2 text-left">Net Revenue</th>
                                            <th class="px-4 py-2 text-left">Avg Invoice Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data['table'] as $row)
                                            <tr class="border-b border-gray-700">
                                                <td class="px-4 py-2">{{ $row['name'] }}</td>
                                                <td class="px-4 py-2">{{ $row['invoices'] }}</td>
                                                <td class="px-4 py-2">Rs {{ number_format($row['gross_revenue']) }}
                                                </td>
                                                <td class="px-4 py-2">Rs {{ number_format($row['net_revenue']) }}</td>
                                                <td class="px-4 py-2">Rs {{ number_format($row['avg_invoice']) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="mt-4">
                                    {{ $data['table']->links() }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex flex-col md:flex-row justify-end items-center gap-4 p-4 lg:p-8">
            <button id="save-pdf-btn"
                class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors w-full md:w-auto">
                <i data-lucide="file-text" class="w-5 h-5"></i>
                Save as PDF
                <span id="pdf-spinner" class="ml-2 hidden">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </span>
            </button>
            <button id="save-excel-btn"
                class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors w-full md:w-auto">
                <i data-lucide="file-spreadsheet" class="w-5 h-5"></i>
                Save as Excel
                <span id="excel-spinner" class="ml-2 hidden">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </span>
            </button>
        </div>

        {{-- Chart.js CDN for chart placeholders --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Chart color palette
            const palette = [
                '#3b82f6', // blue
                '#10b981', // green
                '#f59e42', // orange
                '#ef4444', // red
                '#a78bfa', // purple
                '#fbbf24', // yellow
                '#6366f1', // indigo
                '#14b8a6', // teal
                '#eab308', // amber
                '#f472b6', // pink
            ];
            const chartBgColor = '#1e293b'; // Tailwind bg-gray-800
            const chartTextColor = '#cbd5e1'; // Tailwind text-gray-300

            function getChartOptions(type = 'bar') {
                return {
                    plugins: {
                        legend: {
                            labels: {
                                color: chartTextColor
                            }
                        }
                    },
                    scales: type !== 'pie' ? {
                        x: {
                            ticks: {
                                color: chartTextColor
                            },
                            grid: {
                                color: '#334155'
                            }
                        },
                        y: {
                            ticks: {
                                color: chartTextColor
                            },
                            grid: {
                                color: '#334155'
                            }
                        }
                    } : {},
                    layout: {
                        padding: 10
                    },
                    backgroundColor: chartBgColor
                };
            }

            @if ($type === 'user')
                const userLabels = @json($data['chart']['labels']);
                const userRevenues = @json($data['chart']['revenues']);
                const userInvoiceCounts = @json($data['chart']['invoice_counts']);

                if (document.getElementById('userRevenueBar')) {
                    new Chart(document.getElementById('userRevenueBar').getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: userLabels,
                            datasets: [{
                                label: 'Revenue',
                                data: userRevenues,
                                backgroundColor: userLabels.map((_, i) => palette[i % palette.length]),
                                borderColor: userLabels.map((_, i) => palette[i % palette.length]),
                                borderWidth: 2
                            }]
                        },
                        options: getChartOptions('bar')
                    });
                }
                if (document.getElementById('userRevenuePie')) {
                    new Chart(document.getElementById('userRevenuePie').getContext('2d'), {
                        type: 'pie',
                        data: {
                            labels: userLabels,
                            datasets: [{
                                data: userRevenues,
                                backgroundColor: userLabels.map((_, i) => palette[i % palette.length]),
                                borderColor: chartBgColor,
                                borderWidth: 2
                            }]
                        },
                        options: getChartOptions('pie')
                    });
                }
                if (document.getElementById('userInvoicesLine')) {
                    new Chart(document.getElementById('userInvoicesLine').getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: userLabels,
                            datasets: [{
                                label: 'Invoices',
                                data: userInvoiceCounts,
                                backgroundColor: palette[2],
                                borderColor: palette[2],
                                borderWidth: 2,
                                pointBackgroundColor: palette[2],
                                pointBorderColor: palette[2]
                            }]
                        },
                        options: getChartOptions('line')
                    });
                }
            @endif

            @if ($type === 'invoice')
                const invoiceTrendLabels = @json($data['chart']['trend_labels']);
                const invoiceTrendData = @json($data['chart']['trend_data']);
                const invoiceStatusLabels = @json($data['chart']['status_labels']);
                const invoiceStatusData = @json($data['chart']['status_data']);
                const invoiceUserShopLabels = @json($data['chart']['user_shop_labels']);
                const invoiceUserShopData = @json($data['chart']['user_shop_data']);

                if (document.getElementById('invoiceRevenueLine')) {
                    new Chart(document.getElementById('invoiceRevenueLine').getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: invoiceTrendLabels,
                            datasets: [{
                                label: 'Revenue',
                                data: invoiceTrendData,
                                backgroundColor: palette[3],
                                borderColor: palette[3],
                                borderWidth: 2,
                                pointBackgroundColor: palette[3],
                                pointBorderColor: palette[3]
                            }]
                        },
                        options: getChartOptions('line')
                    });
                }
                if (document.getElementById('invoiceUserShopBar')) {
                    new Chart(document.getElementById('invoiceUserShopBar').getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: invoiceUserShopLabels,
                            datasets: [{
                                label: 'Invoices',
                                data: invoiceUserShopData,
                                backgroundColor: invoiceUserShopLabels.map((_, i) => palette[i % palette
                                    .length]),
                                borderColor: invoiceUserShopLabels.map((_, i) => palette[i % palette.length]),
                                borderWidth: 2
                            }]
                        },
                        options: getChartOptions('bar')
                    });
                }
                // Pie chart for invoice status
                if (document.getElementById('invoiceStatusPie')) {
                    new Chart(document.getElementById('invoiceStatusPie').getContext('2d'), {
                        type: 'pie',
                        data: {
                            labels: ['Completed', 'Pending', 'Partial'],
                            datasets: [{
                                data: [
                                    {{ $data['status_summary']['completed']['count'] }},
                                    {{ $data['status_summary']['pending']['count'] }},
                                    {{ $data['status_summary']['partial']['count'] }}
                                ],
                                backgroundColor: [palette[1], palette[5], palette[0]],
                                borderColor: chartBgColor,
                                borderWidth: 2
                            }]
                        },
                        options: getChartOptions('pie')
                    });
                }
            @endif

            @if ($type === 'shop')
                const shopLabels = @json($data['chart']['bar_labels']);
                const shopRevenues = @json($data['chart']['bar_data']);
                const shopPieLabels = @json($data['chart']['pie_labels']);
                const shopPieData = @json($data['chart']['pie_data']);
                const shopLineLabels = @json($data['chart']['line_labels']);
                const shopLineData = @json($data['chart']['line_data']);

                // Only render charts if chart data exists
                @if (!empty($data['chart']['bar_labels']))
                    if (document.getElementById('shopRevenueBar')) {
                        new Chart(document.getElementById('shopRevenueBar').getContext('2d'), {
                            type: 'bar',
                            data: {
                                labels: @json($data['chart']['bar_labels']),
                                datasets: [{
                                    label: 'Revenue',
                                    data: @json($data['chart']['bar_data']),
                                    backgroundColor: (function() {
                                        let colors = [];
                                        for (let i = 0; i < @json($data['chart']['bar_labels']).length; i++) {
                                            colors.push(palette[i % palette.length]);
                                        }
                                        return colors;
                                    })(),
                                    borderColor: (function() {
                                        let colors = [];
                                        for (let i = 0; i < @json($data['chart']['bar_labels']).length; i++) {
                                            colors.push(palette[i % palette.length]);
                                        }
                                        return colors;
                                    })(),
                                    borderWidth: 2
                                }]
                            },
                            options: getChartOptions('bar')
                        });
                    }
                @endif
                @if (!empty($data['chart']['pie_labels']))
                    if (document.getElementById('shopRevenuePie')) {
                        new Chart(document.getElementById('shopRevenuePie').getContext('2d'), {
                            type: 'pie',
                            data: {
                                labels: @json($data['chart']['pie_labels']),
                                datasets: [{
                                    data: @json($data['chart']['pie_data']),
                                    backgroundColor: (function() {
                                        let colors = [];
                                        for (let i = 0; i < @json($data['chart']['pie_labels']).length; i++) {
                                            colors.push(palette[i % palette.length]);
                                        }
                                        return colors;
                                    })(),
                                    borderColor: chartBgColor,
                                    borderWidth: 2
                                }]
                            },
                            options: getChartOptions('pie')
                        });
                    }
                @endif
                @if (!empty($data['chart']['line_labels']) && !empty($data['chart']['line_data']))
                    if (document.getElementById('shopInvoicesBar')) {
                        new Chart(document.getElementById('shopInvoicesBar').getContext('2d'), {
                            type: 'bar',
                            data: {
                                labels: shopLineLabels,
                                datasets: shopLineData.map(function(ds, idx) {
                                    return {
                                        label: ds.label,
                                        data: ds.data,
                                        backgroundColor: palette[idx % palette.length],
                                        borderColor: palette[idx % palette.length],
                                        borderWidth: 2
                                    };
                                })
                            },
                            options: getChartOptions('bar')
                        });
                    }
                @endif
            @endif

            // Save as PDF function
            document.getElementById('save-pdf-btn').addEventListener('click', function() {
                const spinner = document.getElementById('pdf-spinner');
                spinner.classList.remove('hidden');
                // Simulate PDF generation (replace with AJAX or window.open for real implementation)
                setTimeout(function() {
                    spinner.classList.add('hidden');
                    Swal.fire('Report Saved', 'PDF report has been generated and downloaded.', 'success');
                }, 2000);
            });

            // Save as Excel function
            document.getElementById('save-excel-btn').addEventListener('click', function() {
                const spinner = document.getElementById('excel-spinner');
                spinner.classList.remove('hidden');
                // Simulate Excel generation (replace with AJAX or window.open for real implementation)
                setTimeout(function() {
                    spinner.classList.add('hidden');
                    Swal.fire('Report Saved', 'Excel report has been generated and downloaded.', 'success');
                }, 2000);
            });

            // Sidebar open/close logic for mobile
            document.addEventListener('DOMContentLoaded', function() {
                const openSidebarBtn = document.getElementById('open-sidebar');
                const sidebar = document.getElementById('sidebar');
                const sidebarToggle = document.getElementById('sidebar-toggle');

                if (openSidebarBtn && sidebar && sidebarToggle) {
                    openSidebarBtn.addEventListener('click', function() {
                        sidebar.classList.remove('hidden');
                        openSidebarBtn.classList.add('hidden');
                        document.body.classList.add('overflow-hidden');
                    });

                    sidebarToggle.addEventListener('click', function() {
                        sidebar.classList.add('hidden');
                        openSidebarBtn.classList.remove('hidden');
                        document.body.classList.remove('overflow-hidden');
                    });
                }
            });
        </script>
        <style>
            @media (max-width: 1024px) {
                .lg\:p-8 {
                    padding: 1rem !important;
                }
                .lg\:grid-cols-4, .lg\:grid-cols-5, .lg\:grid-cols-6 {
                    grid-template-columns: 1fr !important;
                }
            }
            @media (max-width: 768px) {
                .grid-cols-1, .md\:grid-cols-3, .md\:grid-cols-2, .lg\:grid-cols-4, .lg\:grid-cols-5, .lg\:grid-cols-6 {
                    grid-template-columns: 1fr !important;
                }
                .lg\:p-8, .lg\:p-6 {
                    padding: 1rem !important;
                }
                .lg\:flex-row {
                    flex-direction: column !important;
                }
                .lg\:w-auto {
                    width: 100% !important;
                }
                .lg\:mt-0 {
                    margin-top: 1rem !important;
                }
                .overflow-x-auto {
                    width: 100vw !important;
                }
                .min-w-full {
                    min-width: 100vw !important;
                }
            }
        </style>
    </body>
</x-app-layout>
