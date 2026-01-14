<div id="sidebar" class="fixed top-0 left-0 w-64 bg-gray-800/80 backdrop-blur-lg shadow-xl border border-gray-700 rounded-2xl sidebar-transition hidden lg:block mx-4 mt-24 h-[50vh] z-50">
    <div class="p-6 flex items-center justify-between">
        <h1 id="sidebar-title" class="text-xl font-bold text-gray-200 opacity-transition">Sales Admin</h1>
        <button id="sidebar-toggle" class="text-gray-400 hover:bg-gray-700 p-2 rounded-lg lg:hidden">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    </div>
    <nav class="px-4 space-y-2 overflow-y-auto max-h-[calc(50vh-80px)]">
        <button onclick="window.location.href='{{ route('admin.dashboard') }}'"
                class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-900 text-blue-300' : 'text-gray-300 hover:bg-gray-700' }}"
                data-tab="dashboard" title="Dashboard">
            <i data-lucide="bar-chart-3" class="h-5 w-5 flex-shrink-0"></i>
            <span class="nav-text opacity-transition">Dashboard</span>
        </button>
        <button onclick="window.location.href='{{ route('admin.users') }}'"
                class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left transition-colors text-gray-300 hover:bg-gray-700"
                data-tab="users" title="Users">
            <i data-lucide="users" class="h-5 w-5 flex-shrink-0"></i>
            <span class="nav-text opacity-transition">Users</span>
        </button>
        <button onclick="window.location.href='{{ route('admin.invoices') }}'"
                class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left transition-colors {{ request()->routeIs('admin.invoices') ? 'bg-blue-900 text-blue-300' : (request()->routeIs('admin.invoices.create') ? 'bg-blue-900 text-blue-300' : 'text-gray-300 hover:bg-gray-700') }}"
                data-tab="invoices" title="Invoices">
            <i data-lucide="file-text" class="h-5 w-5 flex-shrink-0"></i>
            <span class="nav-text opacity-transition">Invoices</span>
        </button>
        {{-- New Shops Section --}}
        <button onclick="window.location.href='{{ route('admin.shops') }}'"
                class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left transition-colors {{ request()->routeIs('admin.shops') ? 'bg-blue-900 text-blue-300' : 'text-gray-300 hover:bg-gray-700' }}"
                data-tab="shops" title="Shops">
            <i data-lucide="shopping-bag" class="h-5 w-5 flex-shrink-0"></i>
            <span class="nav-text opacity-transition">Shops</span>
        </button>
        <button onclick="window.location.href='{{ route('admin.report') }}'"
                class="nav-item w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left transition-colors {{ request()->routeIs('admin.report') ? 'bg-blue-900 text-blue-300' : 'text-gray-300 hover:bg-gray-700' }}"
                data-tab="reports" title="Reports">
            <i data-lucide="pie-chart" class="h-5 w-5 flex-shrink-0"></i>
            <span class="nav-text opacity-transition">Reports</span>
        </button>
    </nav>
</div>
