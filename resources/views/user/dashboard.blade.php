<x-app-layout>
    <body class="bg-gray-900 text-gray-200">
        <div class="flex flex-col lg:flex-row min-h-screen">
            {{-- Sidebar --}}
            <x-user-sidebar
                :totalInvoices="$totalInvoices"
                :pendingCount="$pendingCount"
                :partialCount="$partialCount"
                :totalRevenue="$totalRevenue"
                :totalNetRevenue="$totalNetRevenue"
                :totalAdvance="$totalAdvance"
            />

            {{-- Main Content --}}
            <div class="flex-1 p-4 lg:p-8">
                {{-- Sidebar Open Button --}}
                <button id="open-sidebar"
                    class="mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors lg:hidden">
                    <i data-lucide="menu" class="h-4 w-4"></i>
                </button>

                {{-- Hero Section --}}
                <div class="relative rounded-xl overflow-hidden mb-8">
                    <div class="absolute inset-0 animate-gradient bg-gradient-to-r from-blue-900 via-gray-800 to-blue-700 opacity-70"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between p-8">
                        <div class="w-full md:w-auto flex flex-col items-start">
                            <h1 class="text-3xl md:text-4xl font-extrabold text-white drop-shadow-lg mb-4">
                                Welcome, {{ auth()->user()->name }}
                            </h1>
                            <p class="text-gray-300">Your sales dashboard overview</p>
                        </div>
                        <div class="mt-6 md:mt-0 flex flex-col items-center gap-4">
                            <div class="bg-gray-900 bg-opacity-80 rounded-xl px-8 py-6 shadow-xl flex flex-col items-center">
                                <span id="dashboard-date" class="block text-lg text-blue-300 font-semibold mb-2"></span>
                                <span class="block text-lg text-gray-200 mb-1">Current Time</span>
                                <span id="dashboard-clock" class="text-3xl font-mono font-bold text-blue-200"></span>
                            </div>
                            <button id="user-add-shop-btn"
                                class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                                <i data-lucide="plus-circle" class="me-2"></i>
                                <span>Add Shop</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Filter Section --}}
                <div class="bg-gray-800 p-4 rounded-lg border border-gray-700 mb-6 flex flex-col md:flex-row gap-4 items-center">
                    <div class="flex flex-col gap-2 w-full md:w-auto">
                        <label for="filter-status" class="text-sm text-gray-400">Status</label>
                        <select id="filter-status" class="bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-gray-200">
                            <option value="">All</option>
                            <option value="pending">Pending</option>
                            <option value="partial">Partial</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 w-full md:w-64">
                        <label for="filter-search" class="text-sm text-gray-400">Search</label>
                        <input id="filter-search" type="text" class="bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-gray-200" placeholder="Invoice #, Shop name, Address, Phone">
                    </div>
                    <div class="flex flex-col gap-2 w-full md:w-48">
                        <label for="filter-date" class="text-sm text-gray-400">Date</label>
                        <input id="filter-date" type="date" class="bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 text-gray-200">
                    </div>
                </div>

                {{-- Invoices Section --}}
                <div id="invoices" class="bg-gray-800 p-6 rounded-lg border border-gray-700 overflow-y-auto max-h-[600px]">
                    <h2 class="text-lg font-semibold text-gray-200 mb-4">My Invoices</h2>
                    @if (isset($filteredInvoices) && $filteredInvoices->isNotEmpty())
                        <div id="invoice-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($filteredInvoices as $invoice)
                            <div class="invoice-card bg-gray-900 p-4 rounded-lg border border-gray-700 cursor-pointer
                                @if ($invoice->status === 'completed') cursor-not-allowed opacity-50 @endif"
                                data-status="{{ $invoice->status }}"
                                data-invoice-id="{{ $invoice->id }}"
                                data-invoice-number="{{ $invoice->invoice_number }}"
                                data-shop-name="{{ $invoice->shop->name }}"
                                data-shop-address="{{ $invoice->shop->address }}"
                                data-shop-phone="{{ $invoice->shop->phone }}"
                                data-date="{{ $invoice->created_at->format('Y-m-d') }}"
                                @if ($invoice->status !== 'completed') onclick="showInvoiceDetails({{ $invoice->id }}, '{{ $invoice->invoice_number }}', {{ $invoice->subtotal }}, {{ $invoice->advance }}, {{ $invoice->total_price }})" @endif>
                                <div class="flex items-center justify-between mb-2">
                                    <h3 class="text-lg font-medium text-gray-200">Invoice #{{ $invoice->invoice_number }}</h3>
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                    @if ($invoice->status === 'pending') bg-blue-500 text-black
                                    @elseif($invoice->status === 'completed') bg-green-500 text-black
                                    @elseif($invoice->status === 'partial') bg-yellow-500 text-black @endif">
                                        {{ ucfirst($invoice->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-400">Customer: {{ $invoice->shop->name }}</p>
                                <p class="text-sm text-gray-400">Address: {{ $invoice->shop->address }}</p>
                                <p class="text-sm text-gray-400">Phone: {{ $invoice->shop->phone }}</p>
                                <p class="text-sm text-gray-400">Amount: Rs.{{ $invoice->total_price }}</p>
                                <p class="text-sm text-gray-400">Date: {{ $invoice->created_at->format('Y-m-d') }}</p>
                            </div>
                        @endforeach
                        </div>
                    @else
                        <p class="text-gray-400">No invoices found.</p>
                    @endif
                </div>

                {{-- Add/Edit Shop Modal --}}
                <div id="user-shop-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 transition-all duration-300 hidden overflow-y-auto">
                    <div class="bg-gray-800 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-8 relative">
                        <div class="flex justify-between items-center mb-6">
                            <h2 id="user-shop-modal-title" class="text-2xl font-extrabold text-blue-400 flex items-center gap-2">
                                <i data-lucide="store" class="w-6 h-6 text-blue-400"></i>
                                Add Shop
                            </h2>
                            <button type="button" id="user-cancel-shop-modal" class="text-gray-400 hover:text-gray-200 absolute top-8 right-8">
                                <i data-lucide="x" class="w-6 h-6"></i>
                            </button>
                        </div>
                        <form id="user-shop-form">
                            @csrf
                            <div class="mb-4">
                                <label for="user-shop-name" class="block text-sm font-medium text-gray-400">Name</label>
                                <input id="user-shop-name" type="text"
                                    class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    required>
                            </div>
                            <div class="mb-4">
                                <label for="user-shop-address" class="block text-sm font-medium text-gray-400">Address</label>
                                <input id="user-shop-address" type="text"
                                    class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    required>
                            </div>
                            <div class="mb-4">
                                <label for="user-shop-phone" class="block text-sm font-medium text-gray-400">Phone</label>
                                <input id="user-shop-phone" type="text"
                                    class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="mb-4">
                                <label for="user-shop-notification-method"
                                    class="block text-sm font-medium text-gray-400">Notification Method</label>
                                <select id="user-shop-notification-method"
                                    class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                    <option value="sms">SMS</option>
                                    <option value="whatsapp">WhatsApp</option>
                                    <option value="email">Email</option>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="user-shop-notification-value"
                                    class="block text-sm font-medium text-gray-400">Notification Value</label>
                                <input id="user-shop-notification-value" type="text"
                                    class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    required>
                            </div>
                            <div class="flex flex-col sm:flex-row justify-end gap-4">
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal for Invoice Details --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // SweetAlert dark mode defaults
            Swal.mixin({
                customClass: {
                    confirmButton: 'bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700',
                    cancelButton: 'bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700',
                },
                buttonsStyling: false,
                background: '#1a202c',
                color: '#e2e8f0',
            });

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
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: '2-digit' };
                date.textContent = now.toLocaleDateString(undefined, options);
            }
            setInterval(updateDashboardClock, 1000);
            document.addEventListener('DOMContentLoaded', updateDashboardClock);

            // Sidebar toggle logic (match admin)
            if (typeof sidebarOpen === 'undefined') {
                var sidebarOpen = false;
            }
            document.getElementById('open-sidebar').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                sidebar.classList.remove('hidden');
                this.classList.add('hidden');
                sidebarOpen = true;
            });
            // Optional: Add sidebar close logic if needed

            // Invoice details modal
            function showInvoiceDetails(id, invoiceNumber, subtotal, advance, total) {
                Swal.fire({
                    title: `<span style="font-size:2rem;font-weight:800;color:#60a5fa;">Invoice #${invoiceNumber}</span>`,
                    html: `
                        <div style="background:#1e293b;border-radius:1rem;padding:1.5rem 1rem;box-shadow:0 2px 16px #0003;display:flex;flex-direction:column;align-items:center;gap:1rem;">
                            <div style="width:100%;display:flex;justify-content:space-between;">
                                <span style="color:#38bdf8;font-weight:600;">Subtotal</span>
                                <span style="color:#e2e8f0;">Rs. ${subtotal}</span>
                            </div>
                            <div style="width:100%;display:flex;justify-content:space-between;">
                                <span style="color:#facc15;font-weight:600;">Advance</span>
                                <span style="color:#e2e8f0;">Rs. ${advance}</span>
                            </div>
                            <div style="width:100%;display:flex;justify-content:space-between;">
                                <span style="color:#34d399;font-weight:600;">Total</span>
                                <span style="color:#e2e8f0;">Rs. ${total}</span>
                            </div>
                            <div style="width:100%;margin-top:1rem;display:flex;flex-direction:column;gap:0.5rem;">
                                <label for="paymentMethod" style="color:#60a5fa;font-size:0.95rem;font-weight:500;">Payment Method</label>
                                <select id="paymentMethod" class="swal2-input" style="background:#1e293b;color:#e2e8f0;border:1px solid #374151;">
                                    <option value="cash">Cash</option>
                                    <option value="cheque">Cheque</option>
                                    <option value="bank transfer">Bank Transfer</option>
                                    <option value="card">Card</option>
                                </select>
                            </div>
                            <div id="chequeDetails" style="display:none;width:100%;flex-direction:column;gap:0.5rem;">
                                <div style="display:flex;flex-direction:column;gap:0.5rem;">
                                    <label for="chequeNumber" style="color:#60a5fa;font-size:0.95rem;font-weight:500;">Cheque Number</label>
                                    <input type="text" id="chequeNumber" class="swal2-input" style="background:#1e293b;color:#e2e8f0;border:1px solid #374151;" placeholder="Cheque Number">
                                </div>
                                <div style="display:flex;flex-direction:column;gap:0.5rem;">
                                    <label for="chequeDate" style="color:#60a5fa;font-size:0.95rem;font-weight:500;">Cheque Date</label>
                                    <input type="date" id="chequeDate" class="swal2-input" style="background:#1e293b;color:#e2e8f0;border:1px solid #374151;" placeholder="Cheque Date">
                                </div>
                            </div>
                            <div style="width:100%;display:flex;flex-direction:column;gap:0.5rem;">
                                <label for="paymentAmount" style="color:#60a5fa;font-size:0.95rem;font-weight:500;">Payment Amount</label>
                                <input type="number" id="paymentAmount" class="swal2-input" style="background:#1e293b;color:#e2e8f0;border:1px solid #374151;" placeholder="Enter Payment Amount">
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Save',
                    cancelButtonText: 'Cancel',
                    background: '#1a202c',
                    color: '#e2e8f0',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 me-2', // add margin-end for gap
                        cancelButton: 'bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700',
                        title: 'font-extrabold text-blue-400',
                    },
                    buttonsStyling: false,
                    preConfirm: () => {
                        const paymentMethod = document.getElementById('paymentMethod').value;
                        const paymentAmount = document.getElementById('paymentAmount').value;
                        const chequeNumber = document.getElementById('chequeNumber').value;
                        const chequeDate = document.getElementById('chequeDate').value;

                        if (!paymentAmount || paymentAmount <= 0) {
                            Swal.showValidationMessage('Please enter a valid payment amount');
                        }

                        if (paymentMethod === 'cheque' && (!chequeNumber || !chequeDate)) {
                            Swal.showValidationMessage('Please provide cheque details');
                        }

                        return { paymentMethod, paymentAmount, chequeNumber, chequeDate };
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        completeOrder(id, result.value); // Pass invoice id for API call
                    }
                });

                document.getElementById('paymentMethod').addEventListener('change', function () {
                    const chequeDetails = document.getElementById('chequeDetails');
                    chequeDetails.style.display = this.value === 'cheque' ? 'block' : 'none';
                });
            }

            function completeOrder(id, { paymentMethod, paymentAmount, chequeNumber, chequeDate }) {
                // Show loading spinner while processing
                Swal.fire({
                    title: 'Processing Payment...',
                    html: `
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border: 4px solid #374151; border-top: 4px solid #60a5fa; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                            <p style="color: #9ca3af; margin: 0;">Please wait while we process your payment...</p>
                        </div>
                    `,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    background: '#22223b',
                    color: '#e2e8f0',
                    customClass: {
                        popup: 'rounded-2xl',
                    },
                });

                fetch(`/user/invoices/${id}/complete`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ paymentMethod, paymentAmount, chequeNumber, chequeDate })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Payment Successful!',
                            html: `
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                                    <p style="color: #10b981; margin: 0; font-weight: 600;">Order and payment saved successfully!</p>
                                    <div style="display: flex; align-items: center; gap: 0.5rem; color: #9ca3af;">
                                        <div style="width: 20px; height: 20px; border: 2px solid #374151; border-top: 2px solid #60a5fa; border-radius: 50%; animation: spin 0.8s linear infinite;"></div>
                                        <span style="font-size: 0.9rem;">Preparing your receipt...</span>
                                    </div>
                                </div>
                            `,
                            background: '#22223b',
                            color: '#e2e8f0',
                            confirmButtonColor: '#2563eb',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            customClass: {
                                popup: 'rounded-2xl',
                            },
                        }).then(() => {
                            // Show PDF bill popup after success message with spinner
                            showAdvanceBillPdf(data.payment_detail_id);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Payment Failed',
                            text: data.message || 'Something went wrong during payment processing',
                            background: '#22223b',
                            color: '#e2e8f0',
                            confirmButtonColor: '#ef4444',
                            customClass: {
                                popup: 'rounded-2xl',
                            },
                        });
                    }
                })
                .catch(() => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: 'Unable to complete the order. Please check your connection and try again.',
                        background: '#22223b',
                        color: '#e2e8f0',
                        confirmButtonColor: '#ef4444',
                        customClass: {
                            popup: 'rounded-2xl',
                        },
                    });
                });
            }

            // Function to show advance bill PDF popup
            function showAdvanceBillPdf(paymentDetailId) {
                const pdfUrl = `/user/advance-bill-pdf/${paymentDetailId}`;

                Swal.fire({
                    title: '<span style="font-size:1.8rem;font-weight:800;color:#60a5fa;">Payment Receipt</span>',
                    html: `
                        <div style="background:#1e293b;border-radius:1rem;padding:1rem;margin:1rem 0;">
                            <div style="position: relative; width: 100%; height: 500px; border-radius: 8px; overflow: hidden;">
                                <div id="pdf-loading" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 10; background: rgba(30, 41, 59, 0.9); padding: 2rem; border-radius: 1rem; text-align: center;">
                                    <div style="color: #60a5fa; margin-bottom: 1rem;">
                                        <div style="width: 50px; height: 50px; border: 4px solid #374151; border-top: 4px solid #60a5fa; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 1rem;"></div>
                                        <p style="margin: 0; font-weight: 600;">Generating PDF Receipt...</p>
                                        <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem; color: #9ca3af;">Please wait a moment</p>
                                    </div>
                                </div>
                                <iframe
                                    id="pdf-frame"
                                    src="${pdfUrl}"
                                    style="width: 100%; height: 100%; border: none; border-radius: 8px; opacity: 0; transition: opacity 0.3s ease;"
                                    onload="
                                        setTimeout(() => {
                                            document.getElementById('pdf-loading').style.display='none';
                                            this.style.opacity='1';
                                        }, 1000);
                                    "
                                    onerror="
                                        document.getElementById('pdf-loading').innerHTML='<div style=color:#ef4444;text-align:center;><div style=font-size:2rem;margin-bottom:1rem;>⚠️</div><p>Failed to load PDF receipt</p><p style=font-size:0.9rem;color:#9ca3af;>Please try downloading instead</p></div>';
                                    ">
                                </iframe>
                            </div>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-download"></i> Download PDF',
                    cancelButtonText: 'Close',
                    background: '#1a202c',
                    color: '#e2e8f0',
                    width: '80%',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 me-2',
                        cancelButton: 'bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700',
                    },
                    buttonsStyling: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show download spinner
                        Swal.fire({
                            title: 'Downloading...',
                            html: `
                                <div style="display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                                    <div style="width: 40px; height: 40px; border: 3px solid #374151; border-top: 3px solid #10b981; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                                    <p style="color: #9ca3af; margin: 0;">Preparing your download...</p>
                                </div>
                            `,
                            showConfirmButton: false,
                            timer: 1500,
                            background: '#1a202c',
                            color: '#e2e8f0',
                            customClass: {
                                popup: 'rounded-2xl',
                            },
                        });

                        // Create download link
                        setTimeout(() => {
                            const link = document.createElement('a');
                            link.href = `${pdfUrl}?download=1`;
                            link.target = '_blank';
                            link.download = `advance_bill_${paymentDetailId}.pdf`;
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        }, 500);
                    }
                    // Reload page after closing the PDF popup
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                });

                // Add CSS animation for loading spinner
                if (!document.getElementById('pdf-spinner-style')) {
                    const style = document.createElement('style');
                    style.id = 'pdf-spinner-style';
                    style.innerHTML = `
                        @keyframes spin {
                            0% { transform: rotate(0deg); }
                            100% { transform: rotate(360deg); }
                        }
                    `;
                    document.head.appendChild(style);
                }
            }

            // Invoice filter logic
            document.addEventListener('DOMContentLoaded', function() {
                const statusFilter = document.getElementById('filter-status');
                const searchFilter = document.getElementById('filter-search');
                const dateFilter = document.getElementById('filter-date');
                const invoiceList = document.getElementById('invoice-list');
                function filterInvoices() {
                    const status = statusFilter.value.toLowerCase();
                    const search = searchFilter.value.toLowerCase();
                    const date = dateFilter.value;
                    document.querySelectorAll('.invoice-card').forEach(card => {
                        let show = true;
                        // Status filter
                        if (status && card.dataset.status !== status) show = false;
                        // Search filter
                        if (search) {
                          const fields = [
                            card.dataset.invoiceNumber,
                            card.dataset.shopName?.toLowerCase(),
                            card.dataset.shopAddress?.toLowerCase(),
                            card.dataset.shopPhone?.toLowerCase()
                          ];
                          if (!fields.some(f => f && f.includes(search))) show = false;
                        }
                        // Date filter
                        if (date && card.dataset.date !== date) show = false;
                        card.style.display = show ? '' : 'none';
                    });
                }
                statusFilter.addEventListener('change', filterInvoices);
                searchFilter.addEventListener('input', filterInvoices);
                dateFilter.addEventListener('change', filterInvoices);
            });

            // Add Shop Modal logic for user dashboard
            document.addEventListener('DOMContentLoaded', function() {
                const userAddShopBtn = document.getElementById('user-add-shop-btn');
                const userShopModal = document.getElementById('user-shop-modal');
                const userCancelShopModal = document.getElementById('user-cancel-shop-modal');
                const userShopForm = document.getElementById('user-shop-form');
                const userShopName = document.getElementById('user-shop-name');
                const userShopAddress = document.getElementById('user-shop-address');
                const userShopPhone = document.getElementById('user-shop-phone');
                const userShopNotificationMethod = document.getElementById('user-shop-notification-method');
                const userShopNotificationValue = document.getElementById('user-shop-notification-value');

                if (userAddShopBtn) {
                    userAddShopBtn.addEventListener('click', function() {
                        userShopForm.reset();
                        userShopModal.classList.remove('hidden');
                        document.body.classList.add('overflow-hidden');
                    });
                }
                if (userCancelShopModal) {
                    userCancelShopModal.addEventListener('click', function() {
                        userShopModal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                    });
                }
                if (userShopForm) {
                    userShopForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const formData = new FormData();
                        formData.append('_token', '{{ csrf_token() }}');
                        formData.append('name', userShopName.value.trim());
                        formData.append('address', userShopAddress.value.trim());
                        formData.append('phone', userShopPhone.value.trim());
                        formData.append('notification_method', userShopNotificationMethod.value);
                        formData.append('notification_value', userShopNotificationValue.value.trim());

                        fetch(`{{ route('shops.store') }}`, {
                            method: 'POST',
                            headers: { 'Accept': 'application/json' },
                            body: formData,
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(data => { throw { status: response.status, data }; });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Shop Added',
                                    text: 'The shop has been added successfully!',
                                    background: '#22223b',
                                    color: '#e2e8f0',
                                    confirmButtonColor: '#2563eb'
                                }).then(() => {
                                    userShopModal.classList.add('hidden');
                                    document.body.classList.remove('overflow-hidden');
                                    location.reload();
                                });
                            }
                        })
                        .catch(error => {
                            if (error.status === 422) {
                                const errors = error.data.errors;
                                let errorMessages = '';
                                for (const [field, messages] of Object.entries(errors)) {
                                    errorMessages += `${field}: ${messages.join(', ')}\n`;
                                }
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    text: errorMessages,
                                    background: '#22223b',
                                    color: '#e2e8f0',
                                    confirmButtonColor: '#2563eb'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An error occurred while adding the shop.',
                                    background: '#22223b',
                                    color: '#e2e8f0',
                                    confirmButtonColor: '#2563eb'
                                });
                            }
                        });
                    });
                }
            });
        </script>
        <style>
            /* Animated gradient background - blue/gray theme */
            .animate-gradient {
                background-size: 200% 200%;
                animation: gradientMove 8s ease-in-out infinite;
            }
            @keyframes gradientMove {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }
            .overflow-hidden { overflow: hidden; }
        </style>
    </body>
</x-app-layout>
