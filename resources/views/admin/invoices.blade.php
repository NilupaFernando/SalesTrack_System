{{-- filepath: /F:/RedCode Projects/RC-SalesTrackSystem/resources/views/admin/invoices.blade.php --}}
<x-app-layout>

    <head>
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
        <style>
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

            .overflow-hidden {
                overflow: hidden;
            }

            .loader {
                border-top-color: #3498db;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                to {
                    transform: rotate(360deg);
                }
            }

            /* Dark scrollbar styles for all modal tables */
            .overflow-x-auto::-webkit-scrollbar,
            .max-h-40::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }

            .overflow-x-auto::-webkit-scrollbar-track,
            .max-h-40::-webkit-scrollbar-track {
                background: #374151;
                border-radius: 4px;
            }

            .overflow-x-auto::-webkit-scrollbar-thumb,
            .max-h-40::-webkit-scrollbar-thumb {
                background: #6b7280;
                border-radius: 4px;
            }

            .overflow-x-auto::-webkit-scrollbar-thumb:hover,
            .max-h-40::-webkit-scrollbar-thumb:hover {
                background: #9ca3af;
            }

            /* Firefox scrollbar styles */
            .overflow-x-auto,
            .max-h-40 {
                scrollbar-width: thin;
                scrollbar-color: #6b7280 #374151;
            }

            /* Enhanced responsive styles */
            @media (max-width: 640px) {
                /* Mobile-first approach */
                .fixed.inset-0 {
                    padding: 0.5rem;
                }

                .modal-content {
                    max-height: 90vh;
                    overflow-y: auto;
                    overflow-x: hidden; /* Prevent horizontal scrolling */
                    margin: 0;
                    width: calc(100vw - 1rem) !important;
                }

                /* Hero section mobile */
                .hero-content {
                    padding: 1rem !important;
                    text-align: center;
                }

                .hero-content h1 {
                    font-size: 1.5rem !important;
                    margin-bottom: 0.5rem !important;
                }

                /* Filter area mobile */
                .filter-grid {
                    grid-template-columns: 1fr !important;
                    gap: 0.75rem !important;
                }

                /* Table mobile scrolling */
                .table-wrapper {
                    margin: 0 -1rem;
                    padding: 0 1rem;
                }

                /* Modal adjustments for mobile */
                .modal-header {
                    flex-direction: column;
                    align-items: flex-start !important;
                    gap: 0.5rem;
                }

                .modal-close-btn {
                    position: absolute !important;
                    top: 0.5rem !important;
                    right: 0.5rem !important;
                }

                /* Form grid mobile */
                .form-grid {
                    grid-template-columns: 1fr !important;
                    gap: 1rem !important;
                }

                /* Search cards mobile */
                .search-card {
                    padding: 0.75rem !important;
                    overflow: hidden; /* Prevent horizontal overflow */
                }

                .search-table {
                    font-size: 0.75rem !important;
                }

                .search-table th,
                .search-table td {
                    padding: 0.25rem !important;
                    white-space: nowrap;
                    min-width: auto;
                }

                /* Only allow horizontal scroll for search tables */
                .search-card .overflow-x-auto {
                    overflow-x: auto;
                    overflow-y: hidden;
                }

                /* Button adjustments */
                .modal-buttons {
                    flex-direction: column !important;
                    width: 100% !important;
                }

                .modal-buttons button {
                    width: 100% !important;
                }

                /* Status badges mobile */
                .status-badge {
                    font-size: 0.6875rem !important;
                    padding: 0.125rem 0.375rem !important;
                }

                /* Prevent input fields from causing horizontal scroll */
                input, select, textarea {
                    max-width: 100%;
                    box-sizing: border-box;
                }

                /* Form field containers */
                .form-grid > div {
                    min-width: 0; /* Allow flex items to shrink below content size */
                }

                /* Menu button mobile adjustments */
                #open-sidebar {
                    width: auto !important;
                    padding: 0.5rem !important;
                    justify-content: center;
                }

                #open-sidebar span {
                    display: none !important;
                }
            }

            @media (max-width: 768px) {
                /* Tablet adjustments */
                .lg\:p-8 {
                    padding: 0.75rem !important;
                }

                .lg\:p-6 {
                    padding: 0.75rem !important;
                }

                /* Modal sizing for tablets */
                .modal-content {
                    width: 95vw !important;
                    max-width: none !important;
                    overflow-x: hidden !important;
                }

                /* Grid adjustments */
                .md\:grid-cols-2 {
                    grid-template-columns: 1fr !important;
                }

                .md\:grid-cols-3 {
                    grid-template-columns: repeat(2, 1fr) !important;
                }
            }

            @media (max-width: 1024px) {
                /* Desktop/tablet boundary */
                #invoices-table-wrapper {
                    padding: 1rem !important;
                    margin: 0 -0.5rem;
                }

                .min-w-[700px] {
                    min-width: 100vw !important;
                }

                /* Modal adjustments for smaller screens */
                .modal-content {
                    width: 90vw !important;
                }
            }

            /* Touch-friendly improvements */
            @media (hover: none) and (pointer: coarse) {
                .cursor-pointer {
                    cursor: default;
                }

                .hover\:bg-gray-700:hover {
                    background-color: rgb(55 65 81) !important;
                }

                button {
                    min-height: 44px; /* Minimum touch target size */
                }

                .p-2 {
                    padding: 0.75rem !important; /* Larger touch targets */
                }
            }

            /* Scrollbar improvements for mobile */
            @media (max-width: 768px) {
                .overflow-x-auto::-webkit-scrollbar {
                    height: 4px;
                }

                .max-h-40::-webkit-scrollbar {
                    width: 4px;
                }

                .overflow-x-auto,
                .max-h-40 {
                    scrollbar-width: thin;
                }
            }

            /* Landscape mobile adjustments */
            @media (max-width: 768px) and (orientation: landscape) {
                .modal-content {
                    max-height: 85vh;
                }

                .hero-content {
                    padding: 0.75rem !important;
                }

                .hero-content h1 {
                    font-size: 1.25rem !important;
                }
            }

            /* PDF popup styles */
            .pdf-popup {
                z-index: 9999;
            }

            .pdf-popup .modal-content {
                width: 95vw !important;
                max-width: 95vw !important;
                height: 90vh;
                max-height: 90vh;
                margin: auto;
                display: flex;
                flex-direction: column;
            }

            .pdf-iframe {
                width: 100%;
                height: 100%;
                flex: 1;
                border: none;
                border-radius: 8px;
            }

            .pdf-popup .modal-header {
                flex-shrink: 0;
                border-bottom: 1px solid #374151;
            }

            .pdf-popup .relative {
                flex: 1;
                display: flex;
                flex-direction: column;
                min-height: 0;
            }

            @media (max-width: 768px) {
                .pdf-popup .modal-content {
                    width: 98vw !important;
                    height: 95vh;
                    padding: 0.5rem !important;
                }

                .pdf-iframe {
                    height: 100%;
                }
            }
        </style>
    </head>

    <body class="bg-gray-900 text-gray-200">
        <div class="flex flex-col lg:flex-row min-h-screen">
            <x-sidebar />
            <div class="flex-1 p-2 sm:p-4 lg:p-8">
                <button id="open-sidebar"
                    class="mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors lg:hidden">
                    <i data-lucide="menu" class="h-4 w-4"></i>
                    <span class="ml-2 hidden sm:inline">Menu</span>
                </button>
                {{-- Hero Section --}}
                <div class="relative rounded-xl overflow-hidden mb-4 sm:mb-8">
                    <div
                        class="absolute inset-0 animate-gradient bg-gradient-to-r from-blue-900 via-gray-800 to-blue-700 opacity-70">
                    </div>
                    <div class="hero-content relative z-10 flex flex-col md:flex-row items-center justify-between p-4 sm:p-8">
                        <div class="w-full md:w-auto flex flex-col items-center md:items-start mb-4 md:mb-0">
                            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white drop-shadow-lg mb-2 sm:mb-4 text-center md:text-left">
                                Invoice Management
                            </h1>
                            <p class="text-gray-400 text-sm sm:text-base text-center md:text-left">Manage and view all invoices.</p>
                        </div>
                        <div class="w-full md:w-auto flex justify-center">
                            <div
                                class="bg-gray-900 bg-opacity-80 rounded-xl px-4 sm:px-8 py-4 sm:py-6 shadow-xl flex flex-col items-center">
                                <span id="invoices-date" class="block text-sm sm:text-lg text-blue-300 font-semibold mb-1 sm:mb-2 text-center"></span>
                                <span class="block text-sm sm:text-lg text-gray-200 mb-1">Current Time</span>
                                <span id="invoices-clock" class="text-xl sm:text-3xl font-mono font-bold text-blue-200"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    function updateInvoicesClock() {
                        const clock = document.getElementById('invoices-clock');
                        const date = document.getElementById('invoices-date');
                        if (!clock || !date) return;
                        const now = new Date();
                        const hours = String(now.getHours()).padStart(2, '0');
                        const minutes = String(now.getMinutes()).padStart(2, '0');
                        const seconds = String(now.getSeconds()).padStart(2, '0');
                        clock.textContent = `${hours}:${minutes}:${seconds}`;
                        const options = {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: '2-digit'
                        };
                        date.textContent = now.toLocaleDateString(undefined, options);
                    }
                    setInterval(updateInvoicesClock, 1000);
                    document.addEventListener('DOMContentLoaded', updateInvoicesClock);
                </script>
                {{-- Filter Area + Add Invoice Button --}}
                <div class="filter-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-4 sm:mb-6 items-end">
                    <div class="w-full">
                        <label for="status-filter" class="block text-sm font-medium text-gray-400 mb-1">Filter by Status</label>
                        <select id="status-filter"
                            class="block w-full bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm text-sm sm:text-base">
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="partial">Partially Paid</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="w-full">
                        <label for="search-bar" class="block text-sm font-medium text-gray-400 mb-1">Search</label>
                        <input id="search-bar" type="text" placeholder="Search by shop, user, or invoice ID"
                            class="block w-full bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm text-sm sm:text-base">
                    </div>
                    <div class="w-full">
                        <label for="start-date" class="block text-sm font-medium text-gray-400 mb-1">Date</label>
                        <input id="start-date" type="date"
                            class="block w-full bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm text-sm sm:text-base">
                    </div>
                    <div class="flex items-end w-full">
                        <button id="add-invoice-btn"
                            class="flex items-center justify-center gap-2 px-3 sm:px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors w-full lg:w-auto text-sm sm:text-base">
                            <i data-lucide="plus" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                            <span>Add Invoice</span>
                        </button>
                    </div>
                </div>

                {{-- Invoices Table --}}
                <div class="table-wrapper">
                    <div id="invoices-table-wrapper"
                        class="bg-gray-800 rounded-lg border border-gray-700 p-2 sm:p-4 lg:p-6 overflow-x-auto relative">
                        <div id="loading-spinner"
                            class="absolute inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 hidden">
                            <div class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12">
                            </div>
                        </div>
                        <div class="w-full overflow-x-auto">
                            <table class="min-w-[700px] w-full text-left text-gray-200 text-xs sm:text-sm">
                                <thead class="border-b border-gray-700">
                                    <tr>
                                        <th class="py-2 px-1 sm:px-2 lg:px-4 cursor-pointer text-xs sm:text-sm" id="invoice-id-th">
                                            ID
                                            <span id="invoice-id-sort-icon" class="inline-block ml-1 align-middle">
                                                <svg id="invoice-sort-svg-up" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    style="display: inline;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 15l7-7 7 7" />
                                                </svg>
                                                <svg id="invoice-sort-svg-down" xmlns="http://www.w3.org/2000/svg"
                                                    class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    style="display: none;">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 9l-7 7-7-7" />
                                                </svg>
                                            </span>
                                        </th>
                                        <th class="py-2 px-1 sm:px-2 lg:px-4 text-xs sm:text-sm">Invoice ID</th>
                                        <th class="py-2 px-1 sm:px-2 lg:px-4 text-xs sm:text-sm">User</th>
                                        <th class="py-2 px-1 sm:px-2 lg:px-4 text-xs sm:text-sm">Shop</th>
                                        <th class="py-2 px-1 sm:px-2 lg:px-4 text-xs sm:text-sm">Total Price</th>
                                        <th class="py-2 px-1 sm:px-2 lg:px-4 text-xs sm:text-sm">Status</th>
                                        <th class="py-2 px-1 sm:px-2 lg:px-4 text-xs sm:text-sm">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="invoices-table-body">
                                    <tr class="border-b border-gray-700">
                                        <td colspan="10" class="text-center py-4">
                                            <div class="flex flex-col items-center">
                                                <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                                <p class="text-gray-400 mt-2">No invoices found.</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div id="pagination-controls" class="flex flex-col md:flex-row justify-end items-center mt-4 gap-2"></div>
                        <div id="total-invoices-count" class="absolute left-4 bottom-4 text-gray-400 text-sm"></div>
                    </div>
                </div>

                {{-- Add Invoice Modal --}}
                <div id="add-invoice-modal"
                    class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 transition-all duration-300 hidden overflow-y-auto p-2 sm:p-4">
                    <div
                        class="modal-content bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-4xl p-4 sm:p-6 lg:p-8 relative mx-auto">
                        <div class="modal-header flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 pr-8 sm:pr-0">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-blue-400 flex items-center gap-2 mb-2 sm:mb-0">
                                <i data-lucide="file-text" class="w-5 h-5 sm:w-6 sm:h-6 text-blue-400"></i>
                                Add Invoice
                            </h3>
                            <button id="close-add-invoice-modal"
                                class="modal-close-btn text-gray-400 hover:text-gray-200">
                                <i data-lucide="x" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                            </button>
                        </div>
                        <form id="add-invoice-form" class="space-y-4 sm:space-y-6">
                            <div class="w-full">
                                <label for="invoice-number"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Invoice ID</label>
                                <input id="invoice-number" name="invoice_number" type="text"
                                    class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base"
                                    required>
                            </div>
                            <div class="form-grid grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                <div class="search-card bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4 w-full min-w-0">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-3 sm:mb-4">Search User</h4>
                                    <input id="search-user" type="text"
                                        placeholder="Search by name, email, or phone"
                                        class="block w-full mb-3 sm:mb-4 px-3 sm:px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    <div id="user-loading-spinner"
                                        class="flex justify-center items-center py-4 hidden">
                                        <svg class="animate-spin h-8 w-8 text-gray-200"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                    </div>
                                    <div class="overflow-x-auto max-h-32 sm:max-h-40 border border-gray-700 rounded-lg w-full">
                                        <table class="search-table w-full text-left text-gray-200 text-xs sm:text-sm min-w-max">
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
                                                    <td colspan="4" class="text-center py-4 text-gray-400">No users
                                                        found.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-4">
                                        <label for="selected-user"
                                            class="block text-sm font-medium text-gray-400">Selected User</label>
                                        <input id="selected-user" type="text"
                                            class="block w-full mt-1 bg-gray-900 border-gray-700 text-gray-200 rounded-md shadow-sm"
                                            readonly>
                                    </div>
                                    <input type="hidden" id="user-id" name="user_id">
                                </div>
                                <div class="search-card bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4 w-full min-w-0">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-3 sm:mb-4">Search Shop</h4>
                                    <input id="search-shop" type="text" placeholder="Search by name or phone"
                                        class="block w-full mb-4 px-3 sm:px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    <div id="shop-loading-spinner"
                                        class="flex justify-center items-center py-4 hidden">
                                        <svg class="animate-spin h-8 w-8 text-gray-200"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                    </div>
                                    <div class="overflow-x-auto max-h-32 sm:max-h-40 border border-gray-700 rounded-lg w-full">
                                        <table class="search-table w-full text-left text-gray-200 text-xs sm:text-sm min-w-max">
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
                                                    <td colspan="4" class="text-center py-4 text-gray-400">No shops
                                                        found.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-4">
                                        <label for="selected-shop"
                                            class="block text-sm font-medium text-gray-400">Selected Shop</label>
                                        <input id="selected-shop" type="text"
                                            class="block w-full mt-1 bg-gray-900 border-gray-700 text-gray-200 rounded-md shadow-sm"
                                            readonly>
                                    </div>
                                    <input type="hidden" id="shop-id" name="shop_id">
                                </div>
                            </div>
                            <div class="form-grid grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label for="subtotal"
                                        class="block text-sm font-medium text-gray-400">Subtotal</label>
                                    <input id="subtotal" name="subtotal" type="number" step="0.01"
                                        class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base"
                                        required>
                                </div>
                                <div>
                                    <label for="advance"
                                        class="block text-sm font-medium text-gray-400">Advance</label>
                                    <input id="advance" name="advance" type="number" step="0.01"
                                        class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                </div>
                            </div>
                            <div id="payment-method-wrapper" class="mb-4 hidden">
                                <label for="payment-method" class="block text-sm font-medium text-gray-400">Payment
                                    Method</label>
                                <select id="payment-method" name="payment_method"
                                    class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="bank transfer">Bank Transfer</option>
                                    <option value="card">Card</option>
                                    <option value="cheque">Cheque</option>
                                </select>
                            </div>
                            <div class="form-grid grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label for="total-price" class="block text-sm font-medium text-gray-400">Total
                                        Price</label>
                                    <input id="total-price" name="total_price" type="number" step="0.01"
                                        class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base"
                                        readonly>
                                </div>
                                <div id="status-label">
                                    <label for="total-price" class="block text-sm font-medium text-gray-400">Status</label>
                                    <span id="status-text"
                                        class="px-2 py-1 rounded-lg text-sm font-semibold bg-gray-500 text-black">
                                        Pending
                                    </span>
                                </div>
                            </div>
                            <div id="cheque-details" class="hidden">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label for="cheque-number"
                                            class="block text-sm font-medium text-gray-400">Cheque Number</label>
                                        <input id="cheque-number" name="cheque_number" type="text"
                                            class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    </div>
                                    <div>
                                        <label for="cheque-date"
                                            class="block text-sm font-medium text-gray-400">Cheque Date</label>
                                        <input id="cheque-date" name="cheque_date" type="date"
                                            class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    </div>
                                    <div>
                                        <label for="cheque-amount"
                                            class="block text-sm font-medium text-gray-400">Cheque Amount</label>
                                        <input id="cheque-amount" name="cheque_amount" type="number" step="0.01"
                                            class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-buttons flex flex-col sm:flex-row justify-end mt-6 sm:mt-8 gap-3 sm:gap-4">
                                <button type="submit"
                                    class="px-4 sm:px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold shadow w-full sm:w-auto text-sm sm:text-base">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- View Invoice Modal --}}
                <div id="view-invoice-modal"
                    class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 transition-all duration-300 hidden overflow-y-auto p-2 sm:p-4">
                    <div
                        class="modal-content bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-4xl p-4 sm:p-6 lg:p-8 relative mx-auto">
                        <div class="modal-header flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 pr-8 sm:pr-0">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-blue-400 flex items-center gap-2 mb-2 sm:mb-0">
                                <i data-lucide="file-text" class="w-5 h-5 sm:w-6 sm:h-6 text-blue-400"></i>
                                Invoice Details
                            </h3>
                            <button id="close-view-invoice-modal"
                                class="modal-close-btn text-gray-400 hover:text-gray-200">
                                <i data-lucide="x" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                            </button>
                        </div>
                        <div id="invoice-details-content" class="text-gray-200 relative">
                            <!-- Spinner -->
                            <div id="view-invoice-spinner"
                                class="absolute inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 hidden">
                                <svg class="animate-spin h-8 w-8 text-gray-200" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                    </path>
                                </svg>
                            </div>
                            <!-- Invoice Info Cards -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 mb-4 sm:mb-6">
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-2">Invoice #<span
                                            id="invoice-header"></span></h4>
                                    <span id="invoice-status"
                                        class="status-badge px-2 py-1 rounded-lg text-sm font-semibold"></span>
                                </div>
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-2">Subtotal</h4>
                                    <p id="invoice-subtotal" class="text-xl font-semibold">N/A</p>
                                </div>
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-2">Advance</h4>
                                    <p id="invoice-advance" class="text-xl font-semibold">N/A</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-6 mb-4 sm:mb-6">
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-2">Total Price</h4>
                                    <p id="invoice-total-price" class="text-xl font-semibold">N/A</p>
                                </div>
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-2">Advance/Subtotal Progress</h4>
                                    <div class="w-full bg-gray-700 rounded-full h-4">
                                        <div id="advance-progress-bar" class="bg-green-500 h-4 rounded-full"
                                            style="width: 0%;"></div>
                                    </div>
                                    <p id="advance-progress-text" class="text-sm text-gray-400 mt-2">0%</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-6 mb-4 sm:mb-6">
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-2">User Details</h4>
                                    <p><strong>Name:</strong> <span id="user-name">N/A</span></p>
                                    <p><strong>Email:</strong> <span id="user-email">N/A</span></p>
                                    <p><strong>Phone:</strong> <span id="user-phone">N/A</span></p>
                                </div>
                                <div class="bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-2">Shop Details</h4>
                                    <p><strong>Name:</strong> <span id="shop-name">N/A</span></p>
                                    <p><strong>Location:</strong> <span id="shop-location">N/A</span></p>
                                    <p><strong>Phone:</strong> <span id="shop-phone">N/A</span></p>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row justify-end mt-4 gap-3 sm:gap-0">
                                <button id="show-payment-details-btn"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm sm:text-base w-full sm:w-auto">
                                    Show Payment Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Edit Invoice Modal --}}
                <div id="edit-invoice-modal"
                    class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 transition-all duration-300 hidden overflow-y-auto p-2 sm:p-4">
                    <div class="modal-content bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-4xl p-4 sm:p-6 lg:p-8 relative mx-auto">
                        <div class="modal-header flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 pr-8 sm:pr-0">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-blue-400 flex items-center gap-2 mb-2 sm:mb-0">
                                <i data-lucide="edit" class="w-5 h-5 sm:w-6 sm:h-6 text-blue-400"></i>
                                Edit Invoice
                            </h3>
                            <button id="close-edit-invoice-modal"
                                class="modal-close-btn text-gray-400 hover:text-gray-200">
                                <i data-lucide="x" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                            </button>
                        </div>

                        <!-- Loading Spinner for Edit Modal -->
                        <div id="edit-invoice-spinner" class="absolute inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 hidden">
                            <div class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12"></div>
                        </div>

                        <form id="edit-invoice-form" class="space-y-4 sm:space-y-6">
                            <input type="hidden" id="edit-invoice-id" name="invoice_id">

                            <div class="w-full">
                                <label for="edit-invoice-number" class="block text-sm font-semibold text-gray-300 mb-1">Invoice ID</label>
                                <input id="edit-invoice-number" name="invoice_number" type="text"
                                    class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base"
                                    required>
                            </div>

                            <div class="form-grid grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                                <div class="search-card bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4 w-full min-w-0">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-3 sm:mb-4">Search User</h4>
                                    <input id="edit-search-user" type="text" placeholder="Search by name, email, or phone"
                                        class="block w-full mb-3 sm:mb-4 px-3 sm:px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    <div id="edit-user-loading-spinner" class="flex justify-center items-center py-4 hidden">
                                        <svg class="animate-spin h-8 w-8 text-gray-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                    </div>
                                    <div class="overflow-x-auto max-h-32 sm:max-h-40 border border-gray-700 rounded-lg w-full">
                                        <table class="search-table w-full text-left text-gray-200 text-xs sm:text-sm min-w-max">
                                            <thead class="border-b border-gray-700">
                                                <tr>
                                                    <th class="py-2 px-4">User ID</th>
                                                    <th class="py-2 px-4">Name</th>
                                                    <th class="py-2 px-4">Email</th>
                                                    <th class="py-2 px-4">Phone</th>
                                                </tr>
                                            </thead>
                                            <tbody id="edit-user-table-body">
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-gray-400">No users found.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-4">
                                        <label for="edit-selected-user" class="block text-sm font-medium text-gray-400">Selected User</label>
                                        <input id="edit-selected-user" type="text"
                                            class="block w-full mt-1 bg-gray-900 border-gray-700 text-gray-200 rounded-md shadow-sm" readonly>
                                    </div>
                                    <input type="hidden" id="edit-user-id" name="user_id">
                                </div>

                                <div class="search-card bg-gray-800 border border-gray-700 rounded-xl p-3 sm:p-4 w-full min-w-0">
                                    <h4 class="text-base sm:text-lg font-bold text-blue-300 mb-3 sm:mb-4">Search Shop</h4>
                                    <input id="edit-search-shop" type="text" placeholder="Search by name or phone"
                                        class="block w-full mb-4 px-3 sm:px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    <div id="edit-shop-loading-spinner" class="flex justify-center items-center py-4 hidden">
                                        <svg class="animate-spin h-8 w-8 text-gray-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                    </div>
                                    <div class="overflow-x-auto max-h-32 sm:max-h-40 border border-gray-700 rounded-lg w-full">
                                        <table class="search-table w-full text-left text-gray-200 text-xs sm:text-sm min-w-max">
                                            <thead class="border-b border-gray-700">
                                                <tr>
                                                    <th class="py-2 px-4">Shop ID</th>
                                                    <th class="py-2 px-4">Name</th>
                                                    <th class="py-2 px-4">Location</th>
                                                    <th class="py-2 px-4">Phone</th>
                                                </tr>
                                            </thead>
                                            <tbody id="edit-shop-table-body">
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-gray-400">No shops found.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-4">
                                        <label for="edit-selected-shop" class="block text-sm font-medium text-gray-400">Selected Shop</label>
                                        <input id="edit-selected-shop" type="text"
                                            class="block w-full mt-1 bg-gray-900 border-gray-700 text-gray-200 rounded-md shadow-sm" readonly>
                                    </div>
                                    <input type="hidden" id="edit-shop-id" name="shop_id">
                                </div>
                            </div>

                            <div class="form-grid grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label for="edit-subtotal" class="block text-sm font-medium text-gray-400">Subtotal</label>
                                    <input id="edit-subtotal" name="subtotal" type="number" step="0.01"
                                        class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base"
                                        required>
                                </div>
                                <div>
                                    <label for="edit-advance" class="block text-sm font-medium text-gray-400">Advance</label>
                                    <input id="edit-advance" name="advance" type="number" step="0.01"
                                        class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                </div>
                            </div>

                            <div id="edit-payment-method-wrapper" class="mb-4 hidden">
                                <label for="edit-payment-method" class="block text-sm font-medium text-gray-400">Payment Method</label>
                                <select id="edit-payment-method" name="payment_method"
                                    class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="bank transfer">Bank Transfer</option>
                                    <option value="card">Card</option>
                                    <option value="cheque">Cheque</option>
                                </select>
                            </div>

                            <div class="form-grid grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                                <div>
                                    <label for="edit-total-price" class="block text-sm font-medium text-gray-400">Total Price</label>
                                    <input id="edit-total-price" name="total_price" type="number" step="0.01"
                                        class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base"
                                        readonly>
                                </div>
                                <div id="edit-status-label">
                                    <label for="edit-total-price" class="block text-sm font-medium text-gray-400">Status</label>
                                    <span id="edit-status-text" class="px-2 py-1 rounded-lg text-sm font-semibold bg-gray-500 text-black">
                                        Pending
                                    </span>
                                </div>
                            </div>

                            <div id="edit-cheque-details" class="hidden">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label for="edit-cheque-number" class="block text-sm font-medium text-gray-400">Cheque Number</label>
                                        <input id="edit-cheque-number" name="cheque_number" type="text"
                                            class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    </div>
                                    <div>
                                        <label for="edit-cheque-date" class="block text-sm font-medium text-gray-400">Cheque Date</label>
                                        <input id="edit-cheque-date" name="cheque_date" type="date"
                                            class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    </div>
                                    <div>
                                        <label for="edit-cheque-amount" class="block text-sm font-medium text-gray-400">Cheque Amount</label>
                                        <input id="edit-cheque-amount" name="cheque_amount" type="number" step="0.01"
                                            class="block w-full px-3 sm:px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition text-sm sm:text-base">
                                    </div>
                                </div>
                            </div>

                            <div class="modal-buttons flex flex-col sm:flex-row justify-end mt-6 sm:mt-8 gap-3 sm:gap-4">
                                <button type="submit"
                                    class="px-4 sm:px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold shadow w-full sm:w-auto text-sm sm:text-base">
                                    Update Invoice
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Payment Details Modal -->
                <div id="payment-details-modal"
                    class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 transition-all duration-300 hidden overflow-y-auto p-2 sm:p-4">
                    <div
                        class="modal-content bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-4xl p-4 sm:p-6 lg:p-8 relative mx-auto">
                        <div class="modal-header flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 pr-8 sm:pr-0">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-blue-400 flex items-center gap-2 mb-2 sm:mb-0">
                                <i data-lucide="credit-card" class="w-5 h-5 sm:w-6 sm:h-6 text-blue-400"></i>
                                Payment Details
                            </h3>
                            <button id="close-payment-details-modal"
                                class="modal-close-btn text-gray-400 hover:text-gray-200">
                                <i data-lucide="x" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                            </button>
                        </div>
                        <div id="payment-details-content" class="text-gray-200 relative overflow-x-auto">
                            <p class="text-center text-gray-400">Loading...</p>
                        </div>
                    </div>
                </div>

                {{-- PDF Preview Modal --}}
                <div id="pdf-preview-modal"
                    class="pdf-popup fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 transition-all duration-300 hidden p-2 sm:p-4">
                    <div class="modal-content bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl relative mx-auto overflow-hidden">
                        <div class="modal-header flex flex-col sm:flex-row justify-between items-start sm:items-center p-4 sm:p-6 border-b border-gray-700">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-blue-400 flex items-center gap-2 mb-2 sm:mb-0">
                                <i data-lucide="file-text" class="w-5 h-5 sm:w-6 sm:h-6 text-blue-400"></i>
                                Invoice PDF Preview
                            </h3>
                            <div class="flex items-center gap-2">
                                <button id="download-pdf-btn"
                                    class="px-3 py-1 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Download
                                </button>
                                <button id="close-pdf-preview-modal"
                                    class="text-gray-400 hover:text-gray-200">
                                    <i data-lucide="x" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                                </button>
                            </div>
                        </div>
                        <div class="relative">
                            <div id="pdf-loading-spinner"
                                class="absolute inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 z-10">
                                <div class="flex flex-col items-center">
                                    <svg class="animate-spin h-12 w-12 text-gray-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    <p class="text-gray-200 mt-4">Loading PDF...</p>
                                </div>
                            </div>
                            <iframe id="pdf-iframe" class="pdf-iframe" src="" title="Invoice PDF Preview"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // SweetAlert dark mode defaults
            Swal.mixin({
                customClass: {
                    confirmButton: 'bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700',
                    cancelButton: 'bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700',
                },
                buttonsStyling: false,
                background: '#22223b',
                color: '#e2e8f0',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#4b5563'
            });

            // Helper for dark SweetAlert
            function showSwal(options) {
                return Swal.fire(Object.assign({
                    background: '#22223b',
                    color: '#e2e8f0',
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#4b5563'
                }, options));
            }

            document.addEventListener('DOMContentLoaded', function() {
                const invoicesTableBody = document.getElementById('invoices-table-body');
                const loadingSpinner = document.getElementById('loading-spinner');
                const statusFilter = document.getElementById('status-filter');
                const searchBar = document.getElementById('search-bar');
                const startDate = document.getElementById('start-date');
                const paginationControls = document.getElementById('pagination-controls');
                const totalInvoicesCount = document.getElementById('total-invoices-count');

                // Payment Details Modal elements - SINGLE DECLARATION
                const paymentDetailsModal = document.getElementById('payment-details-modal');
                const closePaymentDetailsModal = document.getElementById('close-payment-details-modal');
                const paymentDetailsContent = document.getElementById('payment-details-content');
                const showPaymentDetailsBtn = document.getElementById('show-payment-details-btn');

                let currentInvoiceId = null;

                let allInvoices = [];
                let currentPage = 1;
                const pageSize = 10;
                let invoiceSortAscending = true;

                function updateInvoiceSortIcon() {
                    document.getElementById('invoice-sort-svg-up').style.display = invoiceSortAscending ? 'inline' : 'none';
                    document.getElementById('invoice-sort-svg-down').style.display = invoiceSortAscending ? 'none' : 'inline';
                }

                document.getElementById('invoice-id-th').addEventListener('click', function() {
                    invoiceSortAscending = !invoiceSortAscending;
                    updateInvoiceSortIcon();
                    renderTable();
                });

                document.addEventListener('DOMContentLoaded', updateInvoiceSortIcon);

                function renderTable() {
                    // Sort invoices by id
                    let invoices = [...allInvoices];
                    invoices.sort((a, b) => invoiceSortAscending ? a.id - b.id : b.id - a.id);

                    const startIdx = (currentPage - 1) * pageSize;
                    const endIdx = startIdx + pageSize;
                    const pageInvoices = invoices.slice(startIdx, endIdx);

                    invoicesTableBody.innerHTML = pageInvoices.length ?
                        pageInvoices.map(invoice => `
                            <tr class="border-b border-gray-700">
                                <td class="py-2 px-2 lg:px-4">${invoice.id}</td>
                                <td class="py-2 px-2 lg:px-4">#${invoice.invoice_number}</td>
                                <td class="py-2 px-2 lg:px-4">${invoice.user ? invoice.user.name : 'N/A'}</td>
                                <td class="py-2 px-2 lg:px-4">${invoice.shop ? invoice.shop.name : 'N/A'}</td>
                                <td class="py-2 px-2 lg:px-4">${invoice.total_price}</td>
                                <td class="py-2 px-2 lg:px-4">
                                    <span class="px-2 py-1 rounded-lg text-sm font-semibold ${
                                        invoice.status === 'pending' ? 'bg-yellow-500 text-black' :
                                        invoice.status === 'completed' ? 'bg-green-500 text-black' :
                                        'bg-gray-500 text-black'
                                    }">
                                        ${invoice.status.charAt(0).toUpperCase() + invoice.status.slice(1)}
                                    </span>
                                </td>
                                <td class="py-2 px-2 lg:px-4 flex gap-2">
                                    <button type="button" class="view-invoice-btn p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors" data-invoice-id="${invoice.id}" title="View">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="generate-pdf-btn p-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors" data-invoice-id="${invoice.id}" title="Generate PDF">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="edit-invoice-btn p-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors" data-invoice-id="${invoice.id}" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="delete-invoice-btn p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors" data-invoice-id="${invoice.id}" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        `).join('') :
                        `<tr>
                            <td colspan="10" class="text-center py-4">
                                <div class="flex flex-col items-center">
                                    <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                    <p class="text-gray-400 mt-2">No invoices found.</p>
                                </div>
                            </td>
                        </tr>`;

                    renderPagination();
                    totalInvoicesCount.textContent = `Total invoices: ${allInvoices.length}`;
                }

                function renderPagination() {
                    const totalPages = Math.ceil(allInvoices.length / pageSize);
                    paginationControls.innerHTML = '';

                    if (totalPages <= 1) return;

                    // Previous Button
                    const prevBtn = document.createElement('button');
                    prevBtn.textContent = 'Previous';
                    prevBtn.className = 'px-3 py-1 bg-gray-700 text-white rounded hover:bg-gray-600';
                    prevBtn.disabled = currentPage === 1;
                    prevBtn.onclick = () => {
                        currentPage--;
                        renderTable();
                    };
                    paginationControls.appendChild(prevBtn);

                    // Page Info
                    const pageInfo = document.createElement('span');
                    pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
                    pageInfo.className = 'px-3 py-1 text-gray-400';
                    paginationControls.appendChild(pageInfo);

                    // Next Button
                    const nextBtn = document.createElement('button');
                    nextBtn.textContent = 'Next';
                    nextBtn.className = 'px-3 py-1 bg-gray-700 text-white rounded hover:bg-gray-600';
                    nextBtn.disabled = currentPage === totalPages;
                    nextBtn.onclick = () => {
                        currentPage++;
                        renderTable();
                    };
                    paginationControls.appendChild(nextBtn);

                    // Last Button
                    const lastBtn = document.createElement('button');
                    lastBtn.textContent = 'Last';
                    lastBtn.className = 'px-3 py-1 bg-gray-700 text-white rounded hover:bg-gray-600';
                    lastBtn.disabled = currentPage === totalPages;
                    lastBtn.onclick = () => {
                        currentPage = totalPages;
                        renderTable();
                    };
                    paginationControls.appendChild(lastBtn);
                }

                function fetchAndUpdateTable() {
                    const status = statusFilter.value;
                    const searchQuery = searchBar.value.toLowerCase();
                    const date = startDate.value;

                    loadingSpinner.classList.remove('hidden');

                    fetch(`{{ route('admin.filterInvoices') }}?status=${status}&search=${searchQuery}&date=${date}`, {
                            headers: {
                                'Accept': 'application/json'
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            allInvoices = data.data || [];
                            currentPage = 1;
                            renderTable();
                        })
                        .catch(() => {
                            allInvoices = [];
                            renderTable();
                        })
                        .finally(() => loadingSpinner.classList.add('hidden'));
                }

                // Initial fetch
                fetchAndUpdateTable();

                // Add event listeners for filter/search/date to re-fetch and reset pagination
                statusFilter.addEventListener('change', fetchAndUpdateTable);
                searchBar.addEventListener('input', fetchAndUpdateTable);
                startDate.addEventListener('change', fetchAndUpdateTable);

                // Expose fetchAndUpdateTable globally for refresh after add/delete
                window.fetchAndUpdateTable = fetchAndUpdateTable;

                // Attach event listeners for view and delete buttons using event delegation
                invoicesTableBody.addEventListener('click', function(event) {
                    const viewBtn = event.target.closest('.view-invoice-btn');
                    const generatePdfBtn = event.target.closest('.generate-pdf-btn');
                    const editBtn = event.target.closest('.edit-invoice-btn');
                    const deleteBtn = event.target.closest('.delete-invoice-btn');

                    if (viewBtn) {
                        const invoiceId = viewBtn.dataset.invoiceId;
                        currentInvoiceId = invoiceId;
                        console.log('Viewing invoice ID:', invoiceId);
                        // Trigger view modal logic
                        const viewInvoiceModal = document.getElementById('view-invoice-modal');
                        const viewInvoiceSpinner = document.getElementById('view-invoice-spinner');
                        viewInvoiceModal.classList.remove('hidden');
                        document.body.classList.add('overflow-hidden');
                        viewInvoiceSpinner.classList.remove('hidden');
                        fetch(`{{ url('admin/invoices') }}/${invoiceId}`)
                            .then(response => response.json())
                            .then(data => {
                                // ...populate modal fields as before...
                                document.getElementById('invoice-header').textContent = data.invoice_number;
                                document.getElementById('invoice-status').textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);
                                document.getElementById('invoice-status').className = `px-2 py-1 rounded-lg text-sm font-semibold ${
                                    data.status === 'pending' ? 'bg-yellow-500 text-black' :
                                    data.status === 'completed' ? 'bg-green-500 text-black' :
                                    'bg-gray-500 text-black'
                                }`;
                                document.getElementById('user-name').textContent = data.user ? data.user.name : 'N/A';
                                document.getElementById('user-email').textContent = data.user ? data.user.email : 'N/A';
                                document.getElementById('user-phone').textContent = data.user ? data.user.phone || 'N/A' : 'N/A';
                                document.getElementById('shop-name').textContent = data.shop ? data.shop.name : 'N/A';
                                document.getElementById('shop-location').textContent = data.shop ? data.shop.address || 'N/A' : 'N/A';
                                document.getElementById('shop-phone').textContent = data.shop ? data.shop.phone || 'N/A' : 'N/A';
                                document.getElementById('invoice-subtotal').textContent = data.subtotal;
                                document.getElementById('invoice-total-price').textContent = data.total_price;
                                document.getElementById('invoice-advance').textContent = data.advance;
                                // Progress bar
                                const subtotal = parseFloat(data.subtotal) || 0;
                                const advance = parseFloat(data.advance) || 0;
                                const progress = subtotal > 0 ? (advance / subtotal) * 100 : 0;
                                document.getElementById('advance-progress-bar').style.width = `${progress}%`;
                                document.getElementById('advance-progress-text').textContent = `${progress.toFixed(2)}%`;
                            })
                            .catch(error => {
                                console.error('Error fetching invoice details:', error);
                            })
                            .finally(() => {
                                viewInvoiceSpinner.classList.add('hidden');
                            });
                    }

                    if (generatePdfBtn) {
                        const invoiceId = generatePdfBtn.dataset.invoiceId;
                        openPdfPreviewModal(invoiceId);
                    }

                    if (editBtn) {
                        const invoiceId = editBtn.dataset.invoiceId;
                        openEditInvoiceModal(invoiceId);
                    }

                    if (deleteBtn) {
                        const invoiceId = deleteBtn.dataset.invoiceId;
                        showSwal({
                            title: 'Are you sure?',
                            text: "You won't be able to revert this!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, delete it!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                fetch(`{{ url('admin/invoices') }}/${invoiceId}`, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json',
                                        },
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.success) {
                                            showSwal({
                                                icon: 'success',
                                                title: 'Deleted!',
                                                text: data.message
                                            });
                                            fetchAndUpdateTable();
                                        } else {
                                            showSwal({
                                                icon: 'error',
                                                title: 'Error!',
                                                text: data.message || 'Failed to delete invoice.'
                                            });
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        showSwal({
                                            icon: 'error',
                                            title: 'Error!',
                                            text: 'An unexpected error occurred.'
                                        });
                                    });
                            }
                        });
                    }
                });

                // View Invoice Modal functionality
                const viewInvoiceModal = document.getElementById('view-invoice-modal');
                const closeViewInvoiceModal = document.getElementById('close-view-invoice-modal');

                // Close view invoice modal
                closeViewInvoiceModal.addEventListener('click', function() {
                    viewInvoiceModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                });

                // Also close modal when clicking outside the modal content
                viewInvoiceModal.addEventListener('click', function(event) {
                    if (event.target === viewInvoiceModal) {
                        viewInvoiceModal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                    }
                });

                // Close the payment details modal
                if (closePaymentDetailsModal) {
                    closePaymentDetailsModal.addEventListener('click', function() {
                        paymentDetailsModal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');

                        // Reload page if payment details were updated
                        if (window.paymentDetailsUpdated) {
                            location.reload();
                        }
                    });
                }

                // Also close modal when clicking outside
                if (paymentDetailsModal) {
                    paymentDetailsModal.addEventListener('click', function(event) {
                        if (event.target === paymentDetailsModal) {
                            paymentDetailsModal.classList.add('hidden');
                            document.body.classList.remove('overflow-hidden');

                            // Reload page if payment details were updated
                            if (window.paymentDetailsUpdated) {
                                location.reload();
                            }
                        }
                    });
                }

                // Show payment details modal
                if (showPaymentDetailsBtn) {
                    showPaymentDetailsBtn.addEventListener('click', function() {
                        console.log('Current invoice ID:', currentInvoiceId);
                        if (!currentInvoiceId) return;

                        paymentDetailsModal.classList.remove('hidden');
                        document.body.classList.add('overflow-hidden');

                        // Reset the update flag when opening the modal
                        window.paymentDetailsUpdated = false;

                        paymentDetailsContent.innerHTML = '<p class="text-center text-gray-400">Loading...</p>';

                        fetch(`{{ url('admin/invoices') }}/${currentInvoiceId}/payment-details`)
                            .then(response => response.json())
                            .then(data => {
                                if (Array.isArray(data) && data.length > 0) {
                                    paymentDetailsContent.innerHTML = `
                                        <div class="overflow-x-auto">
                                            <table class="w-full text-left text-gray-200 text-sm">
                                                <thead class="border-b border-gray-700">
                                                    <tr>
                                                        <th class="py-2 px-4">Payment Method</th>
                                                        <th class="py-2 px-4">Cheque Number</th>
                                                        <th class="py-2 px-4">Cheque Date</th>
                                                        <th class="py-2 px-4">Amount</th>
                                                        <th class="py-2 px-4">Created At</th>
                                                        <th class="py-2 px-4">Updated At</th>
                                                        <th class="py-2 px-4">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    ${data.map(payment => `
                                                        <tr class="border-b border-gray-700">
                                                            <td class="py-2 px-4">${payment.payment_method || 'N/A'}</td>
                                                            <td class="py-2 px-4">${payment.cheque_number || 'N/A'}</td>
                                                            <td class="py-2 px-4">${payment.cheque_date || 'N/A'}</td>
                                                            <td class="py-2 px-4">${payment.amount}</td>
                                                            <td class="py-2 px-4">${payment.created_at ? new Date(payment.created_at).toLocaleString() : 'N/A'}</td>
                                                            <td class="py-2 px-4">${payment.updated_at ? new Date(payment.updated_at).toLocaleString() : 'N/A'}</td>
                                                            <td class="py-2 px-4">
                                                                <div class="flex gap-2">
                                                                    <button type="button" class="edit-payment-btn p-1 bg-green-600 text-white rounded hover:bg-green-700 transition-colors" data-payment-id="${payment.id}" title="Edit Payment">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                                        </svg>
                                                                    </button>
                                                                    <button type="button" class="delete-payment-btn p-1 bg-red-600 text-white rounded hover:bg-red-700 transition-colors" data-payment-id="${payment.id}" title="Delete Payment">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                        </svg>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    `).join('')}
                                                </tbody>
                                            </table>
                                        </div>
                                    `;

                                    // Add event listeners for edit and delete buttons
                                    attachPaymentActionListeners();
                                } else {
                                    paymentDetailsContent.innerHTML = '<p class="text-center text-gray-400">No payment details found.</p>';
                                }
                            })
                            .catch(error => {
                                paymentDetailsContent.innerHTML = '<p class="text-center text-red-500">Failed to load payment details.</p>';
                            });
                    });
                }

                // Function to attach event listeners to payment action buttons
                function attachPaymentActionListeners() {
                    // Edit payment buttons
                    document.querySelectorAll('.edit-payment-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const paymentId = this.dataset.paymentId;
                            openEditPaymentModal(paymentId);
                        });
                    });

                    // Delete payment buttons
                    document.querySelectorAll('.delete-payment-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const paymentId = this.dataset.paymentId;
                            deletePayment(paymentId);
                        });
                    });
                }

                // Function to open edit payment modal
                function openEditPaymentModal(paymentId) {
                    // Fetch payment details
                    fetch(`{{ url('admin/payment-details') }}/${paymentId}`)
                        .then(response => response.json())
                        .then(payment => {
                            // Create and show edit payment modal
                            const editPaymentModal = createEditPaymentModal(payment);
                            document.body.appendChild(editPaymentModal);
                            editPaymentModal.classList.remove('hidden');
                            document.body.classList.add('overflow-hidden');
                        })
                        .catch(error => {
                            showSwal({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to load payment details.'
                            });
                        });
                }

                // Function to create edit payment modal
                function createEditPaymentModal(payment) {
                    const modal = document.createElement('div');
                    modal.id = 'edit-payment-modal';
                    modal.className = 'fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 transition-all duration-300 overflow-y-auto p-2 sm:p-4';

                    modal.innerHTML = `
                        <div class="modal-content bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-4 sm:p-6 relative mx-auto">
                            <div class="modal-header flex justify-between items-center mb-4">
                                <h3 class="text-xl font-extrabold text-blue-400 flex items-center gap-2">
                                    <i data-lucide="edit" class="w-5 h-5"></i>
                                    Edit Payment Detail
                                </h3>
                                <button id="close-edit-payment-modal" class="text-gray-400 hover:text-gray-200">
                                    <i data-lucide="x" class="w-5 h-5"></i>
                                </button>
                            </div>

                            <form id="edit-payment-form" class="space-y-4">
                                <input type="hidden" id="edit-payment-id" value="${payment.id}">

                                <div>
                                    <label for="edit-payment-method" class="block text-sm font-medium text-gray-400 mb-1">Payment Method</label>
                                    <select id="edit-payment-method" name="payment_method" class="block w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                        <option value="cash" ${payment.payment_method === 'cash' ? 'selected' : ''}>Cash</option>
                                        <option value="bank transfer" ${payment.payment_method === 'bank transfer' ? 'selected' : ''}>Bank Transfer</option>
                                        <option value="card" ${payment.payment_method === 'card' ? 'selected' : ''}>Card</option>
                                        <option value="cheque" ${payment.payment_method === 'cheque' ? 'selected' : ''}>Cheque</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="edit-payment-amount" class="block text-sm font-medium text-gray-400 mb-1">Amount</label>
                                    <input id="edit-payment-amount" name="amount" type="number" step="0.01" value="${payment.amount}"
                                        class="block w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" required>
                                </div>

                                <div id="edit-payment-cheque-details" class="${payment.payment_method === 'cheque' ? '' : 'hidden'}">
                                    <div class="grid grid-cols-1 gap-4">
                                        <div>
                                            <label for="edit-payment-cheque-number" class="block text-sm font-medium text-gray-400 mb-1">Cheque Number</label>
                                            <input id="edit-payment-cheque-number" name="cheque_number" type="text" value="${payment.cheque_number || ''}"
                                                class="block w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                        </div>
                                        <div>
                                            <label for="edit-payment-cheque-date" class="block text-sm font-medium text-gray-400 mb-1">Cheque Date</label>
                                            <input id="edit-payment-cheque-date" name="cheque_date" type="date" value="${payment.cheque_date || ''}"
                                                class="block w-full px-3 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row justify-end gap-3 mt-6">
                                    <button type="button" id="cancel-edit-payment" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors w-full sm:w-auto">
                                        Cancel
                                    </button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors w-full sm:w-auto">
                                        Update Payment
                                    </button>
                                </div>
                            </form>
                        </div>
                    `;

                    // Add event listeners
                    const closeBtn = modal.querySelector('#close-edit-payment-modal');
                    const cancelBtn = modal.querySelector('#cancel-edit-payment');
                    const form = modal.querySelector('#edit-payment-form');
                    const paymentMethodSelect = modal.querySelector('#edit-payment-method');
                    const chequeDetails = modal.querySelector('#edit-payment-cheque-details');

                    // Close modal handlers
                    const closeModal = () => {
                        modal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                        setTimeout(() => modal.remove(), 300);
                    };

                    closeBtn.addEventListener('click', closeModal);
                    cancelBtn.addEventListener('click', closeModal);

                    // Close on outside click
                    modal.addEventListener('click', function(e) {
                        if (e.target === modal) closeModal();
                    });

                    // Payment method change handler
                    paymentMethodSelect.addEventListener('change', function() {
                        if (this.value === 'cheque') {
                            chequeDetails.classList.remove('hidden');
                        } else {
                            chequeDetails.classList.add('hidden');
                        }
                    });

                    // Form submission
                    form.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const formData = new FormData(form);
                        const paymentId = document.getElementById('edit-payment-id').value;

                        fetch(`{{ url('admin/payment-details') }}/${paymentId}`, {
                            method: 'PUT',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify(Object.fromEntries(formData)),
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showSwal({
                                    icon: 'success',
                                    title: 'Success',
                                    text: data.message
                                });
                                closeModal();

                                // Set flag to indicate payment details were updated
                                window.paymentDetailsUpdated = true;

                                // Refresh payment details
                                showPaymentDetailsBtn.click();
                                // Refresh main table
                                fetchAndUpdateTable();
                            } else {
                                showSwal({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message || 'Failed to update payment.'
                                });
                            }
                        })
                        .catch(error => {
                            showSwal({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred.'
                            });
                        });
                    });

                    return modal;
                }

                // Function to delete payment
                function deletePayment(paymentId) {
                    showSwal({
                        title: 'Are you sure?',
                        text: "This will delete the payment detail permanently!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            fetch(`{{ url('admin/payment-details') }}/${paymentId}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                },
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    showSwal({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: data.message
                                    });

                                    // Set flag to indicate payment details were updated
                                    window.paymentDetailsUpdated = true;

                                    // Refresh payment details
                                    showPaymentDetailsBtn.click();
                                    // Refresh main table
                                    fetchAndUpdateTable();
                                } else {
                                    showSwal({
                                        icon: 'error',
                                        title: 'Error',
                                        text: data.message || 'Failed to delete payment.'
                                    });
                                }
                            })
                            .catch(error => {
                                showSwal({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An unexpected error occurred.'
                                });
                            });
                        }
                    });
                }

                // PDF Preview Modal functionality
                const pdfPreviewModal = document.getElementById('pdf-preview-modal');
                const closePdfPreviewModal = document.getElementById('close-pdf-preview-modal');
                const pdfLoadingSpinner = document.getElementById('pdf-loading-spinner');
                const pdfIframe = document.getElementById('pdf-iframe');
                const downloadPdfBtn = document.getElementById('download-pdf-btn');

                let currentPdfUrl = '';

                function openPdfPreviewModal(invoiceId) {
                    pdfPreviewModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    pdfLoadingSpinner.classList.remove('hidden');

                    // Generate PDF URL
                    const pdfUrl = `{{ url('admin/invoices') }}/${invoiceId}/pdf`;
                    const downloadUrl = `{{ url('admin/invoices') }}/${invoiceId}/pdf?download=1`;

                    currentPdfUrl = downloadUrl;

                    // Load PDF in iframe
                    pdfIframe.src = pdfUrl;

                    // Hide loading spinner when PDF loads
                    pdfIframe.onload = function() {
                        pdfLoadingSpinner.classList.add('hidden');
                    };

                    // Handle iframe load error
                    pdfIframe.onerror = function() {
                        pdfLoadingSpinner.classList.add('hidden');
                        showSwal({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to load PDF preview.'
                        });
                    };
                }

                // Close PDF preview modal
                closePdfPreviewModal.addEventListener('click', function() {
                    pdfPreviewModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                    pdfIframe.src = '';
                    currentPdfUrl = '';
                });

                // Close PDF modal when clicking outside
                pdfPreviewModal.addEventListener('click', function(event) {
                    if (event.target === pdfPreviewModal) {
                        pdfPreviewModal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                        pdfIframe.src = '';
                        currentPdfUrl = '';
                    }
                });

                // Download PDF button
                downloadPdfBtn.addEventListener('click', function() {
                    if (currentPdfUrl) {
                        // Create temporary link to trigger download
                        const link = document.createElement('a');
                        link.href = currentPdfUrl;
                        link.target = '_blank';
                        link.download = 'invoice.pdf';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                });

                // Handle keyboard shortcuts for PDF modal
                document.addEventListener('keydown', function(event) {
                    if (!pdfPreviewModal.classList.contains('hidden')) {
                        if (event.key === 'Escape') {
                            closePdfPreviewModal.click();
                        } else if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            downloadPdfBtn.click();
                        }
                    }

                    // Handle escape key for payment details modal
                    if (!paymentDetailsModal.classList.contains('hidden')) {
                        if (event.key === 'Escape') {
                            closePaymentDetailsModal.click();
                        }
                    }
                });

                // Add Invoice Modal functionality
                const addInvoiceBtn = document.getElementById('add-invoice-btn');
                const addInvoiceModal = document.getElementById('add-invoice-modal');
                const closeAddInvoiceModal = document.getElementById('close-add-invoice-modal');
                const addInvoiceForm = document.getElementById('add-invoice-form');

                // Show the modal when the "Add Invoice" button is clicked
                addInvoiceBtn.addEventListener('click', function() {
                    addInvoiceModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    // Load initial data for users and shops
                    fetchUsers();
                    fetchShops();
                });

                // Close the modal when the close button is clicked
                closeAddInvoiceModal.addEventListener('click', function() {
                    addInvoiceModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                    addInvoiceForm.reset();
                });

                // Close modal when clicking outside
                addInvoiceModal.addEventListener('click', function(event) {
                    if (event.target === addInvoiceModal) {
                        addInvoiceModal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                        addInvoiceForm.reset();
                    }
                });

                // Add Invoice Form user/shop search functionality
                const searchUserInput = document.getElementById('search-user');
                const userTableBody = document.getElementById('user-table-body');
                const userLoadingSpinner = document.getElementById('user-loading-spinner');
                const selectedUserField = document.getElementById('selected-user');

                const searchShopInput = document.getElementById('search-shop');
                const shopTableBody = document.getElementById('shop-table-body');
                const shopLoadingSpinner = document.getElementById('shop-loading-spinner');
                const selectedShopField = document.getElementById('selected-shop');

                // Fetch and display users
                function fetchUsers(query = '') {
                    userLoadingSpinner.classList.remove('hidden');
                    userTableBody.innerHTML = '';

                    fetch(`{{ route('admin.filterUsers') }}?search=${query}`, {
                            headers: {
                                'Accept': 'application/json'
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!Array.isArray(data)) {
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
                    shopTableBody.innerHTML = '';

                    fetch(`{{ route('shops.fetch') }}?search=${query}`, {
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

                // Event listeners for user and shop search
                searchUserInput.addEventListener('input', function() {
                    fetchUsers(this.value.trim());
                });

                searchShopInput.addEventListener('input', function() {
                    fetchShops(this.value.trim());
                });

                // Event delegation for selecting a user
                userTableBody.addEventListener('click', function(event) {
                    const row = event.target.closest('tr');
                    if (row && row.dataset.userId) {
                        selectedUserField.value = row.dataset.userName;
                        document.getElementById('user-id').value = row.dataset.userId;
                    }
                });

                // Event delegation for selecting a shop
                shopTableBody.addEventListener('click', function(event) {
                    const row = event.target.closest('tr');
                    if (row && row.dataset.shopId) {
                        selectedShopField.value = row.dataset.shopName;
                        document.getElementById('shop-id').value = row.dataset.shopId;
                    }
                });

                // Add Invoice Form calculation functionality
                const subtotalInput = document.getElementById('subtotal');
                const advanceInput = document.getElementById('advance');
                const totalPriceInput = document.getElementById('total-price');
                const paymentMethodWrapper = document.getElementById('payment-method-wrapper');
                const statusText = document.getElementById('status-text');
                const paymentMethodSelect = document.getElementById('payment-method');
                const chequeDetails = document.getElementById('cheque-details');

                function updateTotalPriceAndStatus() {
                    const subtotal = parseFloat(subtotalInput.value) || 0;
                    const advance = parseFloat(advanceInput.value) || 0;
                    const totalPrice = subtotal - advance;

                    totalPriceInput.value = totalPrice >= 0 ? totalPrice.toFixed(2) : '0.00';

                    // Show/hide payment method
                    if (advance > 0) {
                        paymentMethodWrapper.classList.remove('hidden');
                    } else {
                        paymentMethodWrapper.classList.add('hidden');
                    }

                    // Update status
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

                // Event listeners for calculation
                subtotalInput.addEventListener('input', updateTotalPriceAndStatus);
                advanceInput.addEventListener('input', updateTotalPriceAndStatus);

                // Payment method change handler
                paymentMethodSelect.addEventListener('change', function() {
                    if (this.value === 'cheque') {
                        chequeDetails.classList.remove('hidden');
                    } else {
                        chequeDetails.classList.add('hidden');
                    }
                });

                // Form submission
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
                                showSwal({
                                    icon: 'success',
                                    title: 'Success',
                                    text: data.message
                                });
                                addInvoiceModal.classList.add('hidden');
                                document.body.classList.remove('overflow-hidden');
                                addInvoiceForm.reset();
                                fetchAndUpdateTable();
                            } else {
                                showSwal({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message || 'Failed to create invoice.'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showSwal({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred.'
                            });
                        });
                });

                // Add edit modal functionality
                const editInvoiceModal = document.getElementById('edit-invoice-modal');
                const closeEditInvoiceModal = document.getElementById('close-edit-invoice-modal');
                const editInvoiceSpinner = document.getElementById('edit-invoice-spinner');
                const editInvoiceForm = document.getElementById('edit-invoice-form');

                // Close edit modal
                closeEditInvoiceModal.addEventListener('click', function() {
                    editInvoiceModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                });

                // Global function to open edit invoice modal
                window.openEditInvoiceModal = function(invoiceId) {
                    editInvoiceModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    editInvoiceSpinner.classList.remove('hidden');

                    // Fetch invoice details
                    fetch(`{{ url('admin/invoices') }}/${invoiceId}`)
                        .then(response => response.json())
                        .then(data => {
                            // Populate form fields
                            document.getElementById('edit-invoice-id').value = data.id;
                            document.getElementById('edit-invoice-number').value = data.invoice_number;
                            document.getElementById('edit-subtotal').value = data.subtotal;
                            document.getElementById('edit-advance').value = data.advance || 0;
                            document.getElementById('edit-total-price').value = data.total_price;

                            // Set selected user
                            if (data.user) {
                                document.getElementById('edit-selected-user').value = data.user.name;
                                document.getElementById('edit-user-id').value = data.user.id;
                            }

                            // Set selected shop
                            if (data.shop) {
                                document.getElementById('edit-selected-shop').value = data.shop.name;
                                document.getElementById('edit-shop-id').value = data.shop.id;
                            }

                            // Load initial user and shop data for the edit modal
                            fetchEditUsers();
                            fetchEditShops();

                            // Update status and payment method visibility
                            updateEditStatusAndPaymentMethod();

                            // If there are payment details, populate payment method
                            if (data.payment_details && data.payment_details.length > 0) {
                                const paymentDetail = data.payment_details[0];
                                document.getElementById('edit-payment-method').value = paymentDetail.payment_method || '';

                                if (paymentDetail.payment_method === 'cheque') {
                                    document.getElementById('edit-cheque-number').value = paymentDetail.cheque_number || '';
                                    document.getElementById('edit-cheque-date').value = paymentDetail.cheque_date || '';
                                    document.getElementById('edit-cheque-amount').value = paymentDetail.amount || '';
                                    document.getElementById('edit-cheque-details').classList.remove('hidden');
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching invoice details:', error);
                            showSwal({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to load invoice details.'
                            });
                        })
                        .finally(() => {
                            editInvoiceSpinner.classList.add('hidden');
                        });
                };

                // Edit form submission
                editInvoiceForm.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const invoiceId = document.getElementById('edit-invoice-id').value;
                    const formData = new FormData(editInvoiceForm);

                    fetch(`{{ url('admin/invoices') }}/${invoiceId}`, {
                            method: 'PUT',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify(Object.fromEntries(formData)),
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showSwal({
                                    icon: 'success',
                                    title: 'Success',
                                    text: data.message
                                });
                                editInvoiceModal.classList.add('hidden');
                                document.body.classList.remove('overflow-hidden');
                                fetchAndUpdateTable();
                            } else {
                                showSwal({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message || 'Failed to update invoice.'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showSwal({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred.'
                            });
                        });
                });

                // Edit modal user search functionality
                const editSearchUserInput = document.getElementById('edit-search-user');
                const editUserTableBody = document.getElementById('edit-user-table-body');
                const editUserLoadingSpinner = document.getElementById('edit-user-loading-spinner');
                const editSelectedUserField = document.getElementById('edit-selected-user');

                function fetchEditUsers(query = '') {
                    editUserLoadingSpinner.classList.remove('hidden');
                    editUserTableBody.innerHTML = '';

                    fetch(`{{ route('admin.filterUsers') }}?search=${query}`, {
                            headers: {
                                'Accept': 'application/json'
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!Array.isArray(data)) {
                                editUserTableBody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-gray-400">Failed to load users.</td></tr>`;
                                return;
                            }

                            if (data.length === 0) {
                                editUserTableBody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-gray-400">No users found.</td></tr>`;
                            } else {
                                editUserTableBody.innerHTML = data.map(user => `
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
                            editUserTableBody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-gray-400">Failed to load users.</td></tr>`;
                        })
                        .finally(() => {
                            editUserLoadingSpinner.classList.add('hidden');
                        });
                }

                // Edit modal shop search functionality
                const editSearchShopInput = document.getElementById('edit-search-shop');
                const editShopTableBody = document.getElementById('edit-shop-table-body');
                const editShopLoadingSpinner = document.getElementById('edit-shop-loading-spinner');
                const editSelectedShopField = document.getElementById('edit-selected-shop');

                function fetchEditShops(query = '') {
                    editShopLoadingSpinner.classList.remove('hidden');
                    editShopTableBody.innerHTML = '';

                    fetch(`{{ route('shops.fetch') }}?search=${query}`, {
                            headers: {
                                'Accept': 'application/json'
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.length === 0) {
                                editShopTableBody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-gray-400">No shops found.</td></tr>`;
                            } else {
                                editShopTableBody.innerHTML = data.map(shop => `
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
                            editShopTableBody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-gray-400">Failed to load shops.</td></tr>`;
                        })
                        .finally(() => {
                            editShopLoadingSpinner.classList.add('hidden');
                        });
                }

                // Event listeners for edit modal search
                editSearchUserInput.addEventListener('input', function() {
                    fetchEditUsers(this.value.trim());
                });

                editSearchShopInput.addEventListener('input', function() {
                    fetchEditShops(this.value.trim());
                });

                // Event delegation for selecting users in edit modal
                editUserTableBody.addEventListener('click', function(event) {
                    const row = event.target.closest('tr');
                    if (row) {
                        const userId = row.dataset.userId;
                        const userName = row.dataset.userName;
                        editSelectedUserField.value = userName;
                        document.getElementById('edit-user-id').value = userId;
                    }
                });

                // Event delegation for selecting shops in edit modal
                editShopTableBody.addEventListener('click', function(event) {
                    const row = event.target.closest('tr');
                    if (row) {
                        const shopId = row.dataset.shopId;
                        const shopName = row.dataset.shopName;
                        editSelectedShopField.value = shopName;
                        document.getElementById('edit-shop-id').value = shopId;
                    }
                });

                // Edit modal payment method change handler
                const editPaymentMethodSelect = document.getElementById('edit-payment-method');
                const editChequeDetails = document.getElementById('edit-cheque-details');

                editPaymentMethodSelect.addEventListener('change', function() {
                    if (this.value === 'cheque') {
                        editChequeDetails.classList.remove('hidden');
                    } else {
                        editChequeDetails.classList.add('hidden');
                    }
                });

                // Edit modal status and payment method update
                const editSubtotalInput = document.getElementById('edit-subtotal');
                const editAdvanceInput = document.getElementById('edit-advance');
                const editTotalPriceInput = document.getElementById('edit-total-price');
                const editPaymentMethodWrapper = document.getElementById('edit-payment-method-wrapper');
                const editStatusText = document.getElementById('edit-status-text');

                function updateEditStatusAndPaymentMethod() {
                    const advance = parseFloat(editAdvanceInput.value) || 0;
                    const subtotal = parseFloat(editSubtotalInput.value) || 0;

                    // Update total price
                    const totalPrice = subtotal - advance;
                    editTotalPriceInput.value = totalPrice >= 0 ? totalPrice.toFixed(2) : '0.00';

                    // Show/hide payment method
                    if (advance > 0) {
                        editPaymentMethodWrapper.classList.remove('hidden');
                    } else {
                        editPaymentMethodWrapper.classList.add('hidden');
                    }

                    // Update status
                    if (advance === 0) {
                        editStatusText.textContent = 'Pending';
                        editStatusText.className = 'px-2 py-1 rounded-lg text-sm font-semibold bg-gray-500 text-black';
                    } else if (advance < subtotal) {
                        editStatusText.textContent = 'Partial Paid';
                        editStatusText.className = 'px-2 py-1 rounded-lg text-sm font-semibold bg-yellow-500 text-black';
                    } else {
                        editStatusText.textContent = 'Completed';
                        editStatusText.className = 'px-2 py-1 rounded-lg text-sm font-semibold bg-green-500 text-black';
                    }
                }

                // Make the function globally available
                window.updateEditStatusAndPaymentMethod = updateEditStatusAndPaymentMethod;

                editAdvanceInput.addEventListener('input', updateEditStatusAndPaymentMethod);
                editSubtotalInput.addEventListener('input', updateEditStatusAndPaymentMethod);

                // Add touch-friendly table row selection for mobile
                document.addEventListener('DOMContentLoaded', function() {
                    // Enhanced mobile table interaction
                    function makeTableRowsMoreTouchFriendly() {
                        const rows = document.querySelectorAll('tbody tr[data-user-id], tbody tr[data-shop-id]');
                        rows.forEach(row => {
                            row.style.minHeight = window.innerWidth <= 768 ? '48px' : 'auto';
                        });
                    }

                    // Call on load and resize
                    makeTableRowsMoreTouchFriendly();
                    window.addEventListener('resize', makeTableRowsMoreTouchFriendly);

                    // Improved modal positioning for mobile keyboards
                    function adjustModalForKeyboard() {
                        if (window.innerWidth <= 768) {
                            const modals = document.querySelectorAll('.modal-content');
                            modals.forEach(modal => {
                                modal.style.marginBottom = window.visualViewport ?
                                    `${Math.max(0, window.innerHeight - window.visualViewport.height)}px` : '0';
                            });
                        }
                    }

                    if (window.visualViewport) {
                        window.visualViewport.addEventListener('resize', adjustModalForKeyboard);
                    }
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
            });
        </script>
    </body>
</x-app-layout>

