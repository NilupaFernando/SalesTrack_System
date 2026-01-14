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
                        <h2 id="page-title" class="text-2xl lg:text-3xl font-bold text-gray-200">Admin Dashboard Overview
                        </h2>
                        <p id="page-description" class="text-gray-400 mt-1">Monitor your sales performance and key
                            metrics</p>
                    </div>
                    <div class="flex flex-col lg:flex-row gap-3 mt-4 lg:mt-0">
                        {{-- Register User Button --}}
                        <button id="register-user-btn"
                            class="flex items-center gap-2 px-4 py-2 border border-gray-700 rounded-lg text-gray-200 bg-gray-800 hover:bg-gray-700 transition-colors">
                            <i data-lucide="user-plus" class="h-4 w-4"></i>
                            Register User
                        </button>
                        {{-- Create Invoice Button --}}
                        <button id="create-invoice-btn"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i data-lucide="plus" class="h-4 w-4"></i>
                            Create Invoice
                        </button>
                    </div>
                </div>

                 {{-- Hero Section --}}
                <div class="relative rounded-xl overflow-hidden mb-8">
                    <div class="absolute inset-0 animate-gradient bg-gradient-to-r from-blue-900 via-gray-800 to-blue-700 opacity-70"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between p-8">
                        <div class="w-full md:w-auto flex flex-col items-start">
                            <h1 class="text-3xl md:text-4xl font-extrabold text-white drop-shadow-lg mb-4">
                                Welcome, {{ Auth::user()->name }}
                            </h1>

                        </div>
                        <div class="mt-6 md:mt-0 flex flex-col items-center">
                            <div class="bg-gray-900 bg-opacity-80 rounded-xl px-8 py-6 shadow-xl flex flex-col items-center">
                                <span id="dashboard-date" class="block text-lg text-blue-300 font-semibold mb-2"></span>
                                <span class="block text-lg text-gray-200 mb-1">Current Time</span>
                                <span id="dashboard-clock" class="text-3xl font-mono font-bold text-blue-200"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <style>
                    /* Animated gradient background - blue/gray theme */
                    .animate-gradient {
                        background-size: 200% 200%;
                        animation: gradientMove 8s ease-in-out infinite;
                    }

                    @keyframes gradientMove {
                        0% {
                            background-position: 0% 50%;
                        }

                        50% {
                            background-position: 100% 50%;
                        }

                        100% {
                            background-position: 0% 50%;
                        }
                    }
                </style>
                <script>
                    // Live clock and date for dashboard hero section
                    function updateDashboardClock() {
                        const clock = document.getElementById('dashboard-clock');
                        const date = document.getElementById('dashboard-date');
                        if (!clock || !date) return;
                        const now = new Date();
                        const hours = String(now.getHours()).padStart(2, '0');
                        const minutes = String(now.getMinutes()).padStart(2, '0');
                        const seconds = String(now.getSeconds()).padStart(2, '0');
                        clock.textContent = `${hours}:${minutes}:${seconds}`;
                        // Format date as "Day, DD Month YYYY"
                        const options = { weekday: 'long', year: 'numeric', month: 'long', day: '2-digit' };
                        date.textContent = now.toLocaleDateString(undefined, options);
                    }
                    setInterval(updateDashboardClock, 1000);
                    document.addEventListener('DOMContentLoaded', updateDashboardClock);

                    // Reload dashboard once on first load in this session
                    document.addEventListener('DOMContentLoaded', function() {
                        if (!sessionStorage.getItem('dashboardReloaded')) {
                            sessionStorage.setItem('dashboardReloaded', 'true');
                            location.reload();
                        }
                    });
                </script>

                {{-- Dashboard Content --}}
                <div id="dashboard-content" class="tab-content">
                    {{-- Stats Cards --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                        <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-sm font-medium text-gray-400">Total Revenue</h3>
                                <i data-lucide="dollar-sign" class="h-4 w-4 text-gray-500"></i>
                            </div>
                            <div class="text-2xl font-bold text-gray-200">Rs {{ number_format($totalRevenue, 2) }}</div>
                            <p class="text-xs text-gray-400">
                                {{-- Optionally show growth rate for revenue if needed --}}
                            </p>
                        </div>
                        <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-sm font-medium text-gray-400">Active Users</h3>
                                <i data-lucide="users" class="h-4 w-4 text-gray-500"></i>
                            </div>
                            <div class="text-2xl font-bold text-gray-200">{{ $activeUserCount }}</div>
                            <p class="text-xs text-gray-400">
                                Total number of active users in the system
                            </p>
                        </div>
                        <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-sm font-medium text-gray-400">Invoices</h3>
                                <i data-lucide="file-text" class="h-4 w-4 text-gray-500"></i>
                            </div>
                            <div class="text-2xl font-bold text-gray-200">{{ $invoiceCount }}</div>
                            <p class="text-xs text-gray-400">
                                {{-- Optionally show invoice growth rate --}}
                            </p>
                        </div>
                        <div class="bg-gray-800 p-6 rounded-lg border border-gray-700">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-sm font-medium text-gray-400">Growth Rate</h3>
                                <i data-lucide="trending-up" class="h-4 w-4 text-gray-500"></i>
                            </div>
                            <div class="text-2xl font-bold text-gray-200">
                                {{ $growthRate > 0 ? '+' : '' }}{{ $growthRate }}%
                            </div>
                            <p class="text-xs text-gray-400">
                                <span class="text-green-400">
                                    {{ $growthRate > 0 ? '+' : '' }}{{ $growthRate }}%
                                </span> from last month
                            </p>
                        </div>
                    </div>

                    {{-- Recent Activity --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-gray-800 rounded-lg border border-gray-700">
                            <div class="p-6 border-b border-gray-700">
                                <h3 class="text-lg font-semibold text-gray-200">Recent Invoices</h3>
                                <p class="text-sm text-gray-400">Latest invoice activity</p>
                            </div>
                            <div class="p-6 space-y-4">
                                @foreach ($recentInvoices as $invoice)
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="font-medium text-gray-200">{{ $invoice->invoice_number }}</p>
                                            <p class="text-sm text-gray-400">{{ $invoice->shop ? $invoice->shop->name : 'N/A' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-medium text-gray-200">Rs {{ number_format($invoice->advance, 2) }}</p>
                                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                                @if ($invoice->status === 'completed') bg-green-400 text-green-900
                                                @elseif ($invoice->status === 'partial') bg-yellow-400 text-yellow-900
                                                @else bg-gray-400 text-gray-900 @endif">
                                                {{ ucfirst($invoice->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="bg-gray-800 rounded-lg border border-gray-700">
                            <div class="p-6 border-b border-gray-700">
                                <h3 class="text-lg font-semibold text-gray-200">Recent Users</h3>
                                <p class="text-sm text-gray-400">Newly registered users</p>
                            </div>
                            <div id="recent-users-container" class="p-6 space-y-4">
                                @foreach ($recentUsers as $user)
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="font-medium text-gray-200">{{ $user->name }}</p>
                                            <p class="text-sm text-gray-400">{{ $user->email }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-gray-200">
                                                <span
                                                    class="
                                                    @if ($user->role === 'admin') bg-red-500 text-black px-2 py-1 rounded-full
                                                    @elseif($user->role === 'user') bg-blue-500 text-black px-2 py-1 rounded-full
                                                    @elseif($user->role === 'user') bg-green-500 text-black px-2 py-1 rounded-full @endif
                                                ">
                                                    {{ ucfirst($user->role) }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Register User Modal --}}
                <div id="register-user-modal"
                    class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 transition-all duration-300 hidden">
                    <div class="bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-8 relative">
                        <h2 class="text-2xl font-extrabold text-blue-400 mb-6 flex items-center gap-2">
                            <i data-lucide="user-plus" class="w-6 h-6 text-blue-400"></i>
                            Register User
                        </h2>
                        <form id="register-user-form" class="space-y-5">
                            {{-- Name --}}
                            <div>
                                <label for="modal-name" class="block text-sm font-semibold text-gray-300 mb-1">Name</label>
                                <input id="modal-name" class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" type="text" name="name" required />
                            </div>
                            {{-- Email --}}
                            <div>
                                <label for="modal-email" class="block text-sm font-semibold text-gray-300 mb-1">Email</label>
                                <input id="modal-email" class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" type="email" name="email" required />
                            </div>
                            {{-- Phone --}}
                            <div>
                                <label for="modal-phone" class="block text-sm font-semibold text-gray-300 mb-1">Phone</label>
                                <input id="modal-phone" class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" type="text" name="phone" />
                            </div>
                            {{-- Role --}}
                            <div>
                                <label for="modal-role" class="block text-sm font-semibold text-gray-300 mb-1">Role</label>
                                <select id="modal-role" name="role"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    <option value="user" selected>User</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            {{-- Password --}}
                            <div class="relative">
                                <label for="modal-password" class="block text-sm font-semibold text-gray-300 mb-1">Password</label>
                                <input id="modal-password" class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition pr-10" type="password" name="password" required />
                                <button type="button" id="toggle-password" class="absolute right-3 top-8 text-gray-400 hover:text-blue-400 focus:outline-none">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                            </div>
                            {{-- Confirm Password --}}
                            <div class="relative">
                                <label for="modal-password-confirmation" class="block text-sm font-semibold text-gray-300 mb-1">Confirm Password</label>
                                <input id="modal-password-confirmation" class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition pr-10" type="password" name="password_confirmation" required />
                                <button type="button" id="toggle-password-confirmation" class="absolute right-3 top-8 text-gray-400 hover:text-blue-400 focus:outline-none">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <div class="flex justify-end gap-2 mt-6">
                                <button type="button" id="close-modal-btn"
                                    class="px-4 py-2 bg-gray-700 text-gray-200 rounded-lg hover:bg-gray-600 transition-colors font-semibold">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold shadow">
                                    Register
                                </button>
                            </div>
                        </form>
                        <button type="button" id="close-modal-btn"
                            class="absolute top-4 right-4 text-gray-400 hover:text-gray-200 transition">
                            <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>
                </div>

                {{-- Create Invoice Modal --}}
                <div id="create-invoice-modal"
                    class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 transition-all duration-300 hidden">
                    <div class="bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-8 relative">
                        <h2 class="text-2xl font-extrabold text-blue-400 mb-6 flex items-center gap-2">
                            <i data-lucide="file-text" class="w-6 h-6 text-blue-400"></i>
                            Create Invoice
                        </h2>
                        <div class="flex flex-col gap-4 mb-6">
                            <button id="create-single-invoice"
                                class="w-full px-4 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors flex items-center justify-center gap-2 shadow">
                                <i data-lucide="plus" class="w-5 h-5"></i>
                                Single Invoice Creation
                            </button>
                            <a href="{{ route('admin.bulkInvoice') }}"
                                class="w-full px-4 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition-colors flex items-center justify-center gap-2 shadow">
                                <i data-lucide="layers" class="w-5 h-5"></i>
                                Bulk Invoice Creation
                            </a>
                        </div>
                        <div class="flex justify-end mt-2 gap-2">
                            <button id="close-invoice-modal"
                                class="px-4 py-2 bg-gray-700 text-gray-200 rounded-lg hover:bg-gray-600 transition-colors font-semibold">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
                {{-- Add Invoice Modal --}}
                <div id="add-invoice-modal"
                    class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 transition-all duration-300 hidden overflow-y-auto">
                    <div class="bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-3xl p-8 relative">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-2xl font-extrabold text-blue-400 flex items-center gap-2">
                                <i data-lucide="file-text" class="w-6 h-6 text-blue-400"></i>
                                Add Invoice
                            </h3>
                            <button id="close-add-invoice-modal" class="text-gray-400 hover:text-gray-200 absolute top-8 right-8">
                                <i data-lucide="x" class="w-6 h-6"></i>
                            </button>
                        </div>
                        <form id="add-invoice-form" class="space-y-6">
                            {{-- Invoice Number --}}
                            <div>
                                <label for="invoice-number" class="block text-sm font-semibold text-gray-300 mb-1">Invoice ID</label>
                                <input id="invoice-number" name="invoice_number" type="text"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                    required>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- User Search Card --}}
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-4 mb-4">
                                    <h4 class="text-lg font-bold text-blue-300 mb-4">Search User</h4>
                                    <input id="search-user" type="text" placeholder="Search by name, email, or phone"
                                        class="block w-full mb-4 px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    <div id="user-loading-spinner" class="flex justify-center items-center py-4 hidden">
                                        <svg class="animate-spin h-8 w-8 text-gray-200" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                    </div>
                                    <div class="overflow-x-auto max-h-40 border border-gray-700 rounded-lg">
                                        <table class="w-full text-left text-gray-200 text-sm">
                                            <thead class="border-b border-gray-700">
                                                <tr>
                                                    <th class="py-2 px-4">User ID</th>
                                                    <th class="py-2 px-4">Name</th>
                                                    <th class="py-2 px-4">Email</th>
                                                    <th class="py-2 px-4">Phone</th>
                                                </tr>
                                            </thead>
                                            <tbody id="user-table-body">
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-gray-400">No users found.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-4">
                                        <label for="selected-user" class="block text-sm font-medium text-gray-400">Selected User</label>
                                        <input id="selected-user" type="text"
                                            class="block w-full mt-1 bg-gray-900 border-gray-700 text-gray-200 rounded-md shadow-sm"
                                            readonly>
                                    </div>
                                    <input type="hidden" id="user-id" name="user_id">
                                </div>
                                {{-- Shop Search Card --}}
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-4 mb-4">
                                    <h4 class="text-lg font-bold text-blue-300 mb-4">Search Shop</h4>
                                    <input id="search-shop" type="text" placeholder="Search by name or phone"
                                        class="block w-full mb-4 px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    <div id="shop-loading-spinner" class="flex justify-center items-center py-4 hidden">
                                        <svg class="animate-spin h-8 w-8 text-gray-200" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                    </div>
                                    <div class="overflow-x-auto max-h-40 border border-gray-700 rounded-lg">
                                        <table class="w-full text-left text-gray-200 text-sm">
                                            <thead class="border-b border-gray-700">
                                                <tr>
                                                    <th class="py-2 px-4">Shop ID</th>
                                                    <th class="py-2 px-4">Name</th>
                                                    <th class="py-2 px-4">Location</th>
                                                    <th class="py-2 px-4">Phone</th>
                                                </tr>
                                            </thead>
                                            <tbody id="shop-table-body">
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-gray-400">No shops found.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-4">
                                        <label for="selected-shop" class="block text-sm font-medium text-gray-400">Selected Shop</label>
                                        <input id="selected-shop" type="text"
                                            class="block w-full mt-1 bg-gray-900 border-gray-700 text-gray-200 rounded-md shadow-sm"
                                            readonly>
                                    </div>
                                    <input type="hidden" id="shop-id" name="shop_id">
                                </div>
                            </div>

                            {{-- Invoice Details --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="subtotal" class="block text-sm font-medium text-gray-400">Subtotal</label>
                                    <input id="subtotal" name="subtotal" type="number" step="0.01"
                                        class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                        required>
                                </div>
                                <div>
                                    <label for="advance" class="block text-sm font-medium text-gray-400">Advance</label>
                                    <input id="advance" name="advance" type="number" step="0.01"
                                        class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                </div>
                            </div>
                            <div id="payment-method-wrapper" class="mb-4 hidden">
                                <label for="payment-method" class="block text-sm font-medium text-gray-400">Payment Method</label>
                                <select id="payment-method" name="payment_method"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="bank transfer">Bank Transfer</option>
                                    <option value="card">Card</option>
                                    <option value="cheque">Cheque</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="total-price" class="block text-sm font-medium text-gray-400">Total Price</label>
                                    <input id="total-price" name="total_price" type="number" step="0.01"
                                        class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                        readonly>
                                </div>
                                <div id="status-label">
                                    <label for="total-price" class="block text-sm font-medium text-gray-400">Total Status</label>
                                    <span id="status-text"
                                        class="px-2 py-1 rounded-lg text-sm font-semibold bg-gray-500 text-black">
                                        Pending
                                    </span>
                                </div>
                            </div>
                            <div id="cheque-details" class="hidden">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label for="cheque-number" class="block text-sm font-medium text-gray-400">Cheque Number</label>
                                        <input id="cheque-number" name="cheque_number" type="text"
                                            class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    </div>
                                    <div>
                                        <label for="cheque-date" class="block text-sm font-medium text-gray-400">Cheque Date</label>
                                        <input id="cheque-date" name="cheque_date" type="date"
                                            class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    </div>
                                    <div>
                                        <label for="cheque-amount" class="block text-sm font-medium text-gray-400">Cheque Amount</label>
                                        <input id="cheque-amount" name="cheque_amount" type="number" step="0.01"
                                            class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end mt-8">
                                <button type="submit"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold shadow">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // Set SweetAlert default options for dark mode
            Swal.mixin({
                customClass: {
                    confirmButton: 'bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700',
                    cancelButton: 'bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700',
                },
                buttonsStyling: false,
                background: '#1a202c',
                color: '#e2e8f0',
            });

            // Ensure sidebarOpen is not redeclared
            if (typeof sidebarOpen === 'undefined') {
                var sidebarOpen = false; // Sidebar starts hidden
            }

            // Sidebar toggle functionality
            document.getElementById('sidebar-toggle').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                const openSidebarButton = document.getElementById('open-sidebar');

                sidebarOpen = !sidebarOpen;

                if (sidebarOpen) {
                    sidebar.classList.remove('hidden');
                    openSidebarButton.classList.add('hidden');
                } else {
                    sidebar.classList.add('hidden');
                    openSidebarButton.classList.remove('hidden');
                }
            });

            // Open Sidebar Button functionality
            document.getElementById('open-sidebar').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                const openSidebarButton = document.getElementById('open-sidebar');

                sidebar.classList.remove('hidden');
                openSidebarButton.classList.add('hidden');

                sidebarOpen = true;
            });

            // Sidebar toggle for desktop
            document.querySelectorAll('.lg\\:sidebar-toggle').forEach(button => {
                button.addEventListener('click', function() {
                    const sidebar = document.getElementById('sidebar');
                    sidebarOpen = !sidebarOpen;

                    if (sidebarOpen) {
                        sidebar.classList.remove('hidden');
                    } else {
                        sidebar.classList.add('hidden');
                    }
                });
            });

            // Tab switching functionality
            function setActiveTab(tab) {
                // Hide all tab contents
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.add('hidden');
                });

                // Show selected tab content
                document.getElementById(tab + '-content').classList.remove('hidden');

                // Update navigation active state
                document.querySelectorAll('.nav-item').forEach(item => {
                    item.classList.remove('bg-blue-50', 'text-blue-700');
                    item.classList.add('text-gray-700', 'hover:bg-gray-100');
                });

                document.query.querySelector(`[data-tab="${tab}"]`).classList.remove('text-gray-700', 'hover:bg-gray-100');
                document.query.querySelector(`[data-tab="${tab}"]`).classList.add('bg-blue-50', 'text-blue-700');

                // Update page title and description
                const titles = {
                    dashboard: 'Dashboard Overview',
                    users: 'User Management',
                    invoices: 'Invoice Management'
                };

                const descriptions = {
                    dashboard: 'Monitor your sales performance and key metrics',
                    users: 'Manage user accounts and permissions',
                    invoices: 'Create and track invoices'
                };

                document.getElementById('page-title').textContent = titles[tab];
                document.getElementById('page-description').textContent = descriptions[tab];

                activeTab = tab;
            }

            // Button functionality
            function registerUser() {
                // Example: Add dynamic content and reinitialize icons
                const newButton = document.createElement('button');
                newButton.innerHTML = '<i data-lucide="user-plus"></i> New User';
            }

            function createInvoice() {
                // Example: Add dynamic content and reinitialize icons
                const newButton = document.createElement('button');
                newButton.innerHTML = '<i data-lucide="file-text"></i> New Invoice';
                newButton.className = 'px-4 py-2 bg-blue-600 text-white rounded-lg';
                document.body.appendChild(newButton);
            }

            // Register User Modal logic
            const registerUserBtn = document.getElementById('register-user-btn');
            const registerUserModal = document.getElementById('register-user-modal');
            const closeModalBtn = document.getElementById('close-modal-btn');
            const closeModalBtnTop = document.querySelector('#register-user-modal .absolute.top-4.right-4');
            const registerUserForm = document.getElementById('register-user-form');

            // Show modal
            registerUserBtn.addEventListener('click', function() {
                registerUserModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            });

            // Hide modal (bottom Cancel button)
            closeModalBtn.addEventListener('click', function() {
                registerUserModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            });

            // Hide modal (top-right X button)
            if (closeModalBtnTop) {
                closeModalBtnTop.addEventListener('click', function() {
                    registerUserModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                });
            }

            // Eye icon toggle for password fields
            document.addEventListener('DOMContentLoaded', function() {
                // Password field toggle
                const passwordInput = document.getElementById('modal-password');
                const passwordToggle = document.getElementById('toggle-password');
                passwordToggle.addEventListener('click', function() {
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        passwordToggle.innerHTML = '<i data-lucide="eye-off" class="w-5 h-5"></i>';
                    } else {
                        passwordInput.type = 'password';
                        passwordToggle.innerHTML = '<i data-lucide="eye" class="w-5 h-5"></i>';
                    }
                    if (window.lucide) lucide.createIcons();
                });

                // Confirm password field toggle
                const confirmInput = document.getElementById('modal-password-confirmation');
                const confirmToggle = document.getElementById('toggle-password-confirmation');
                confirmToggle.addEventListener('click', function() {
                    if (confirmInput.type === 'password') {
                        confirmInput.type = 'text';
                        confirmToggle.innerHTML = '<i data-lucide="eye-off" class="w-5 h-5"></i>';
                    } else {
                        confirmInput.type = 'password';
                        confirmToggle.innerHTML = '<i data-lucide="eye" class="w-5 h-5"></i>';
                    }
                    if (window.lucide) lucide.createIcons();
                });
            });

            // Form submission logic with SweetAlert in dark mode
            registerUserForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(registerUserForm);

                fetch('{{ route('admin.registerUser') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'User Registered',
                                text: 'User registered successfully!',
                                background: '#22223b',
                                color: '#e2e8f0',
                                confirmButtonColor: '#2563eb',
                            });
                            registerUserModal.classList.add('hidden');
                            document.body.classList.remove('overflow-hidden');
                            // Clear form fields after success
                            registerUserForm.reset();
                            // Reset eye icons
                            document.getElementById('toggle-password').innerHTML = '<i data-lucide="eye" class="w-5 h-5"></i>';
                            document.getElementById('toggle-password-confirmation').innerHTML = '<i data-lucide="eye" class="w-5 h-5"></i>';
                            // Refresh Recent Users
                            fetch('{{ route('admin.recentUsers') }}')
                                .then(response => response.text())
                                .then(html => {
                                    document.querySelector('#recent-users-container').innerHTML = html;
                                });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Registration Failed',
                                text: data.message,
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while registering the user.',
                        });
                    });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const registerUserBtn = document.getElementById('register-user-btn');
                const registerUserModal = document.getElementById('register-user-modal');
                const closeModalBtn = document.getElementById('close-modal-btn');

                // Show modal and disable scrolling
                registerUserBtn.addEventListener('click', function() {
                    registerUserModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden'); // Disable scrolling
                });

                // Hide modal and enable scrolling
                closeModalBtn.addEventListener('click', function() {
                    registerUserModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden'); // Enable scrolling
                });

                const createInvoiceBtn = document.getElementById('create-invoice-btn');
                const createInvoiceModal = document.getElementById('create-invoice-modal');
                const closeInvoiceModal = document.getElementById('close-invoice-modal');
                const createSingleInvoice = document.getElementById('create-single-invoice');
                const createBulkInvoice = document.getElementById('create-bulk-invoice');

                // Show modal
                createInvoiceBtn.addEventListener('click', function() {
                    createInvoiceModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden'); // Disable scrolling
                });

                // Hide modal
                closeInvoiceModal.addEventListener('click', function() {
                    createInvoiceModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden'); // Enable scrolling
                });

                const addInvoiceModal = document.getElementById('add-invoice-modal');
                const closeAddInvoiceModal = document.getElementById('close-add-invoice-modal');

                // Show the "Add Invoice" modal
                createSingleInvoice.addEventListener('click', function() {
                    addInvoiceModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden'); // Disable scrolling
                });

                // Close the "Add Invoice" modal
                closeAddInvoiceModal.addEventListener('click', function() {
                    addInvoiceModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden'); // Enable scrolling
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const createSingleInvoice = document.getElementById('create-single-invoice');
                const addInvoiceModal = document.getElementById('add-invoice-modal');
                const closeAddInvoiceModal = document.getElementById('close-add-invoice-modal');
                const addInvoiceForm = document.getElementById('add-invoice-form');
                const subtotalInput = document.getElementById('subtotal');
                const advanceInput = document.getElementById('advance');
                const totalPriceInput = document.getElementById('total-price');

                // Show the "Add Invoice" modal
                createSingleInvoice.addEventListener('click', function() {
                    addInvoiceModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden'); // Disable scrolling
                });

                // Close the "Add Invoice" modal
                closeAddInvoiceModal.addEventListener('click', function() {
                    addInvoiceModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden'); // Enable scrolling
                });

                // Calculate and update the total price
                function updateTotalPrice() {
                    const subtotal = parseFloat(subtotalInput.value) || 0;
                    const advance = parseFloat(advanceInput.value) || 0;
                    totalPriceInput.value = (subtotal - advance).toFixed(2);
                }

                subtotalInput.addEventListener('input', updateTotalPrice);
                advanceInput.addEventListener('input', updateTotalPrice);

                // Handle form submission
                addInvoiceForm.addEventListener('submit', function(event) {
                    event.preventDefault();

                    const formData = new FormData(addInvoiceForm);

                    fetch('{{ route('admin.invoices.store') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                            body: formData,
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Get the invoice number from the form
                                const invoiceNumber = addInvoiceForm.invoice_number.value;
                                // Fetch the invoice ID using the invoice number
                                fetch(`{{ route('admin.getInvoiceIdsByNumbers') }}?invoice_numbers=${invoiceNumber}`, {
                                    headers: { 'Accept': 'application/json' }
                                })
                                .then(res => res.json())
                                .then(idsData => {
                                    if (idsData.success && Array.isArray(idsData.ids) && idsData.ids.length > 0) {
                                        const invoiceId = idsData.ids[0];
                                        const pdfUrl = `/admin/invoices/single/pdf/${invoiceId}`;
                                        Swal.fire({
                                            title: 'Invoice Created',
                                            html: `
                                                <div style="position:relative;height:500px;">
                                                    <button id="close-single-pdf-popup-btn" style="position:absolute;top:8px;right:8px;background:#22223b;color:#fff;border:none;font-size:1.5rem;line-height:1;width:36px;height:36px;border-radius:50%;cursor:pointer;z-index:10;">&times;</button>
                                                    <div id="single-pdf-spinner-overlay" style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(34,34,59,0.7);display:flex;align-items:center;justify-content:center;z-index:9;">
                                                        <div>
                                                            <svg class="animate-spin" style="height:48px;width:48px;color:#60a5fa;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                                            </svg>
                                                            <div style="color:#e0e7ef;text-align:center;margin-top:12px;">Loading PDF preview...</div>
                                                        </div>
                                                    </div>
                                                    <iframe id="single-pdf-iframe" src="${pdfUrl}" style="width:100%;height:100%;border-radius:12px;border:1px solid #374151;z-index:8;"></iframe>
                                                </div>
                                                <div class="flex justify-center gap-4 mt-4">
                                                    <button id="save-single-pdf-btn" class="swal2-confirm bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Save PDF</button>
                                                    <button id="print-single-pdf-btn" class="swal2-confirm bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Print PDF</button>
                                                </div>
                                            `,
                                            showConfirmButton: false,
                                            showCancelButton: false,
                                            width: 700,
                                            background: '#22223b',
                                            color: '#e2e8f0',
                                            didOpen: () => {
                                                document.getElementById('save-single-pdf-btn').onclick = function() {
                                                    const link = document.createElement('a');
                                                    link.href = pdfUrl + '?download=1';
                                                    link.download = 'invoice.pdf';
                                                    link.click();
                                                };
                                                document.getElementById('print-single-pdf-btn').onclick = function() {
                                                    window.open(pdfUrl, '_blank');
                                                };
                                                document.getElementById('close-single-pdf-popup-btn').onclick = function() {
                                                    Swal.close();
                                                    window.location.reload();
                                                };
                                                // Spinner logic
                                                const iframe = document.getElementById('single-pdf-iframe');
                                                const spinner = document.getElementById('single-pdf-spinner-overlay');
                                                if (iframe && spinner) {
                                                    iframe.addEventListener('load', function() {
                                                        spinner.style.display = 'none';
                                                    });
                                                }
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Invoice Created',
                                            text: 'Invoice created successfully, but PDF preview is unavailable.',
                                            background: '#22223b',
                                            color: '#e2e8f0',
                                            confirmButtonColor: '#2563eb',
                                        }).then(() => {
                                            window.location.reload();
                                        });
                                    }
                                });
                                addInvoiceModal.classList.add('hidden');
                                document.body.classList.remove('overflow-hidden');
                                addInvoiceForm.reset();
                                // ...existing code for refreshing recent invoices...
                            } else {
                                // ...existing code...
                            }
                        })
                        .catch(error => {
                            // ...existing code...
                        });
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const searchUserInput = document.getElementById('search-user');
                const userTableBody = document.getElementById('user-table-body');
                const userLoadingSpinner = document.getElementById('user-loading-spinner');
                const selectedUserField = document.getElementById('selected-user');
                let selectedUserId = null;

                const searchShopInput = document.getElementById('search-shop');
                const shopTableBody = document.getElementById('shop-table-body');
                const shopLoadingSpinner = document.getElementById('shop-loading-spinner');
                const selectedShopField = document.getElementById('selected-shop');
                let selectedShopId = null;

                // Fetch and display users
                function fetchUsers(query = '') {
                    userLoadingSpinner.classList.remove('hidden');
                    userTableBody.innerHTML = ''; // Clear previous content

                    fetch(`{{ route('admin.filterUsers') }}?search=${query}`, { // Use the new route name
                            headers: {
                                'Accept': 'application/json'
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!Array.isArray(data)) {
                                console.error('Invalid response format:', data);
                                userTableBody.innerHTML =
                                    `<tr><td colspan="4" class="text-center py-4 text-gray-400">Failed to load users.</td></tr>`;
                                return;
                            }

                            if (data.length === 0) {
                                userTableBody.innerHTML =
                                    `<tr><td colspan="4" class="text-center py-4 text-gray-400">No users found.</td></tr>`;
                            } else {
                                userTableBody.innerHTML = data.map(user => `
                                <tr class="border-b border-gray-700 hover:bg-gray-700 cursor-pointer" data-user-id="${user.id}" data-user-name="${user.name}">
                                    <td class="py-2 px-4">${user.id}</td>
                                    <td class="py-2 px-4">${user.name}</td>
                                    <td class="py-2 px-4">${user.email}</td>
                                    <td class="py-2 px-4">${user.phone || 'N/A'}</td>
                                </tr>
                            `).join('');
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching users:', error);
                            userTableBody.innerHTML =
                                `<tr><td colspan="4" class="text-center py-4 text-gray-400">Failed to load users.</td></tr>`;
                        })
                        .finally(() => {
                            userLoadingSpinner.classList.add('hidden');
                        });
                }

                // Fetch and display shops
                function fetchShops(query = '') {
                    shopLoadingSpinner.classList.remove('hidden');
                    shopTableBody.innerHTML = ''; // Clear previous content

                    fetch(`{{ route('shops.fetch') }}?search=${query}`, { // Use the new route name
                            headers: {
                                'Accept': 'application/json'
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.length === 0) {
                                shopTableBody.innerHTML =
                                    `<tr><td colspan="4" class="text-center py-4 text-gray-400">No shops found.</td></tr>`;
                            } else {
                                shopTableBody.innerHTML = data.map(shop => `
                                <tr class="border-b border-gray-700 hover:bg-gray-700 cursor-pointer" data-shop-id="${shop.id}" data-shop-name="${shop.name}">
                                    <td class="py-2 px-4">${shop.id}</td>
                                    <td class="py-2 px-4">${shop.name}</td>
                                    <td class="py-2 px-4">${shop.address || 'N/A'}</td>
                                    <td class="py-2 px-4">${shop.phone || 'N/A'}</td>
                                </tr>
                            `).join('');
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching shops:', error);
                            shopTableBody.innerHTML =
                                `<tr><td colspan="4" class="text-center py-4 text-gray-400">Failed to load shops.</td></tr>`;
                        })
                        .finally(() => {
                            shopLoadingSpinner.classList.add('hidden');
                        });
                }

                // Event listener for user search
                searchUserInput.addEventListener('input', function() {
                    fetchUsers(this.value.trim());
                });

                // Event listener for shop search
                searchShopInput.addEventListener('input', function() {
                    fetchShops(this.value.trim());
                });

                // Event delegation for selecting a user
                userTableBody.addEventListener('click', function(event) {
                    const row = event.target.closest('tr');
                    if (row) {
                        selectedUserId = row.dataset.userId;
                        selectedUserField.value = row.dataset.userName;
                        document.getElementById('user-id').value = selectedUserId; // Set user_id hidden input
                    }
                });

                // Event delegation for selecting a shop
                shopTableBody.addEventListener('click', function(event) {
                    const row = event.target.closest('tr');
                    if (row) {
                        selectedShopId = row.dataset.shopId;
                        selectedShopField.value = row.dataset.shopName;
                        document.getElementById('shop-id').value = selectedShopId; // Set shop_id hidden input
                    }
                });

                // Initial fetch for users and shops
                fetchUsers();
                fetchShops();
            });

            document.addEventListener('DOMContentLoaded', function() {
                const subtotalInput = document.getElementById('subtotal');
                const advanceInput = document.getElementById('advance');
                const totalPriceInput = document.getElementById('total-price');

                // Function to calculate and update the total price
                function updateTotalPrice() {
                    const subtotal = parseFloat(subtotalInput.value) || 0; // Default to 0 if empty
                    const advance = parseFloat(advanceInput.value) || 0; // Default to 0 if empty
                    const totalPrice = subtotal - advance;

                    // Ensure the total price is not negative
                    totalPriceInput.value = totalPrice >= 0 ? totalPrice.toFixed(2) : '0.00';
                }

                // Add event listeners to update the total price on input changes
                subtotalInput.addEventListener('input', updateTotalPrice);
                advanceInput.addEventListener('input', updateTotalPrice);
            });


            document.addEventListener('DOMContentLoaded', function() {
                const paymentMethodSelect = document.getElementById('payment-method');
                const chequeDetails = document.getElementById('cheque-details');

                paymentMethodSelect.addEventListener('change', function() {
                    if (this.value === 'cheque') {
                        chequeDetails.classList.remove('hidden');
                    } else {
                        chequeDetails.classList.add('hidden');
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const advanceInput = document.getElementById('advance');
                const subtotalInput = document.getElementById('subtotal');
                const paymentMethodWrapper = document.getElementById('payment-method-wrapper');
                const statusText = document.getElementById('status-text');

                function updateStatusAndPaymentMethod() {
                    const advance = parseFloat(advanceInput.value) || 0;
                    const subtotal = parseFloat(subtotalInput.value) || 0;

                    if (advance > 0) {
                        paymentMethodWrapper.classList.remove('hidden');
                    } else {
                        paymentMethodWrapper.classList.add('hidden');
                    }

                    if (advance === 0) {
                        statusText.textContent = 'Pending';
                        statusText.className = 'px-2 py-1 rounded-lg text-sm font-semibold bg-gray-500 text-black';
                    } else if (advance < subtotal) {
                        statusText.textContent = 'Partial Paid';
                        statusText.className = 'px-2 py-1 rounded-lg text-sm font-semibold bg-yellow-500 text-black';
                    } else {
                        statusText.textContent = 'Completed';
                        statusText.className = 'px-2 py-1 rounded-lg text-sm font-semibold bg-green-500 text-black';
                    }
                }

                advanceInput.addEventListener('input', updateStatusAndPaymentMethod);
                subtotalInput.addEventListener('input', updateStatusAndPaymentMethod);
            });

            document.addEventListener('DOMContentLoaded', function() {
                const advanceInput = document.getElementById('advance');
                const paymentMethodWrapper = document.getElementById('payment-method-wrapper');

                advanceInput.addEventListener('input', function() {
                    const advance = parseFloat(this.value) || 0;
                    if (advance > 0) {
                        paymentMethodWrapper.classList.remove('hidden');
                    } else {
                        paymentMethodWrapper.classList.add('hidden');
                    }
                });
            });
        </script>

        <style>
            /* Ensure the body doesn't scroll when overflow-hidden is applied */
            .overflow-hidden {
                overflow: hidden;
            }
        </style>
    </body>
</x-app-layout>
