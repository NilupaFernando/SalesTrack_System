<div id="sidebar-backdrop" class="fixed inset-0 bg-black bg-opacity-70 z-40 hidden lg:hidden"></div>
<div id="sidebar" class="fixed top-0 left-0 w-64 bg-gray-900/95 backdrop-blur-lg shadow-xl border border-gray-700 rounded-2xl sidebar-transition z-50 hidden lg:block ml-4 mt-24 h-[70vh] px-4">
    {{-- X Button for mobile view --}}
    <button id="close-sidebar-btn" class="absolute top-4 right-4 lg:hidden text-gray-500 hover:text-gray-300 transition">
        <i data-lucide="x" class="w-6 h-6"></i>
    </button>
    <h2 class="text-xl font-extrabold text-blue-300 mb-6 flex items-center gap-2 mt-6 mx-4">
        <i data-lucide="layout-dashboard" class="w-6 h-6 text-blue-300"></i>
        Overview
    </h2>
    <div class="space-y-4 overflow-y-auto max-h-[calc(70vh-5rem)] pr-2">
        {{-- Modern Invoice Overview Card with Progress Bar --}}
        <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 p-4 rounded-xl shadow flex flex-col mb-2 border border-gray-700">
            <span class="flex items-center gap-2 text-base font-semibold text-blue-300 mb-3">
                <i data-lucide="file-text" class="h-5 w-5 text-blue-400"></i>
                Invoices Overview
            </span>
            <div class="flex flex-col gap-2 mb-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-400">Total</span>
                    <span class="text-xl font-bold text-gray-100">{{ $totalInvoices ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-blue-400">Pending</span>
                    <span class="text-xl font-bold text-blue-300">{{ $pendingCount ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-yellow-400">Partial</span>
                    <span class="text-xl font-bold text-yellow-200">{{ $partialCount ?? 0 }}</span>
                </div>
            </div>
            {{-- Progress Bar --}}
            @php
                $pendingPercent = ($totalInvoices ?? 0) > 0 ? round(($pendingCount ?? 0) / ($totalInvoices ?? 1) * 100) : 0;
                $partialPercent = ($totalInvoices ?? 0) > 0 ? round(($partialCount ?? 0) / ($totalInvoices ?? 1) * 100) : 0;
            @endphp
            <div class="w-full h-3 bg-gray-800 rounded-full flex overflow-hidden">
                <div class="h-3 bg-blue-700" style="width: {{ $pendingPercent }}%"></div>
                <div class="h-3 bg-yellow-500" style="width: {{ $partialPercent }}%"></div>
                <div class="h-3 bg-gray-900 flex-1"></div>
            </div>
            <div class="flex justify-between mt-1 text-xs text-gray-400">
                <span>Pending: {{ $pendingPercent }}%</span>
                <span>Partial: {{ $partialPercent }}%</span>
            </div>
        </div>
        {{-- Revenue Cards Modern Style --}}

        <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 p-4 rounded-xl shadow flex flex-col mb-2 border border-gray-700">
            <span class="flex items-center gap-2 text-base font-semibold text-blue-300 mb-2">
                <i data-lucide="calculator" class="h-5 w-5 text-blue-300"></i>
                Total Net Revenue
            </span>
            <span class="text-xl font-extrabold text-blue-200">Rs {{ number_format($totalNetRevenue ?? 0, 2) }}</span>
        </div>
        <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 p-4 rounded-xl shadow flex flex-col mb-2 border border-gray-700">
            <span class="flex items-center gap-2 text-base font-semibold text-yellow-400 mb-2">
                <i data-lucide="credit-card" class="h-5 w-5 text-yellow-400"></i>
                Total Advance
            </span>
            <span class="text-xl font-extrabold text-yellow-200">Rs {{ number_format($totalAdvance ?? 0, 2) }}</span>
        </div>
        <div class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 p-4 rounded-xl shadow flex flex-col mb-2 border border-gray-700">
            <span class="flex items-center gap-2 text-base font-semibold text-green-300 mb-2">
                <i data-lucide="dollar-sign" class="h-5 w-5 text-green-300"></i>
                Total Revenue
            </span>
            <span class="text-xl font-extrabold text-green-200">Rs {{ number_format($totalRevenue ?? 0, 2) }}</span>
        </div>
    </div>
</div>
<script>
    // Close sidebar on mobile when X button is clicked
    document.addEventListener('DOMContentLoaded', function() {
        var closeBtn = document.getElementById('close-sidebar-btn');
        var sidebar = document.getElementById('sidebar');
        var openSidebarBtn = document.getElementById('open-sidebar');
        var backdrop = document.getElementById('sidebar-backdrop');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                sidebar.classList.add('hidden');
                if (openSidebarBtn) openSidebarBtn.classList.remove('hidden');
                if (backdrop) backdrop.classList.add('hidden');
            });
        }
        // Show backdrop when sidebar is opened
        if (openSidebarBtn) {
            openSidebarBtn.addEventListener('click', function() {
                sidebar.classList.remove('hidden');
                openSidebarBtn.classList.add('hidden');
                if (backdrop) backdrop.classList.remove('hidden');
            });
        }
        // Clicking backdrop closes sidebar
        if (backdrop) {
            backdrop.addEventListener('click', function() {
                sidebar.classList.add('hidden');
                if (openSidebarBtn) openSidebarBtn.classList.remove('hidden');
                backdrop.classList.add('hidden');
            });
        }
    });
</script>
