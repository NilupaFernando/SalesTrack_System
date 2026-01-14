<x-app-layout>
    <body class="bg-gray-900 text-gray-200">
        <div class="flex flex-col lg:flex-row min-h-screen">
            {{-- Include Sidebar Component --}}
            <x-sidebar />

            {{-- Main Content --}}
            <div class="flex-1 p-4 lg:p-8">
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-200 mb-4">Create Invoice for Collector</h1>
                <p class="text-sm lg:text-base text-gray-400 mb-6">Select a collector and manage invoices to create a new invoice.</p>

                {{-- Collector Section --}}
                <div class="bg-gray-800 p-4 lg:p-6 rounded-lg shadow-lg mb-6">
                    <h2 class="text-lg lg:text-xl font-bold text-gray-200 mb-4">Collector</h2>
                    <div id="collector-details" class="text-sm lg:text-base text-gray-400">
                        <p>No collector selected.</p>
                    </div>
                    <button id="select-collector-btn" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Select Collector
                    </button>
                </div>

                {{-- Divider --}}
                <hr class="border-gray-700 my-6">

                {{-- Filter Area --}}
                <div class="flex flex-col lg:flex-row gap-4 mb-6">
                    {{-- Status Filter --}}
                    <div class="w-full lg:w-auto">
                        <label for="status-filter" class="block text-sm font-medium text-gray-400">Filter by Status</label>
                        <select id="status-filter" class="block w-full mt-1 bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm">
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="partial">Partially Paid</option>
                        </select>
                    </div>

                    {{-- Search Bar --}}
                    <div class="flex-1">
                        <label for="search-bar" class="block text-sm font-medium text-gray-400">Search</label>
                        <input id="search-bar" type="text" placeholder="Search by invoice id or shop name or user name"
                            class="block w-full mt-1 bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm">
                    </div>
                </div>

                {{-- Invoices Table --}}
                <div id="invoices-table-wrapper" class="bg-gray-800 rounded-lg border border-gray-700 p-4 lg:p-6 overflow-x-auto relative">
                    {{-- Spinner --}}
                    <div id="loading-spinner" class="absolute inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 hidden">
                        <div class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12"></div>
                    </div>

                    {{-- Scrollable Table --}}
                    <div class="max-h-60 overflow-y-auto"> <!-- Removed pagination filter -->
                        <table class="w-full text-left text-gray-200 text-sm lg:text-base">
                            <thead class="border-b border-gray-700">
                                <tr>
                                    <th class="py-2 px-2 lg:px-4">Invoice ID</th>
                                    <th class="py-2 px-2 lg:px-4">User</th>
                                    <th class="py-2 px-2 lg:px-4">Shop</th>
                                    <th class="py-2 px-2 lg:px-4">Subtotal</th>
                                    <th class="py-2 px-2 lg:px-4">Advance</th>
                                    <th class="py-2 px-2 lg:px-4">Total Price</th>
                                    <th class="py-2 px-2 lg:px-4">Status</th>
                                    <th class="py-2 px-2 lg:px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="invoices-table-body">
                                {{-- Table content dynamically loaded here --}}
                                <tr class="border-b border-gray-700">
                                    <td colspan="8" class="text-center py-4">
                                        <div class="flex flex-col items-center">
                                            <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                            <p class="text-gray-400 mt-2">No invoices found.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Added Collector Invoices Section --}}
                <div id="collector-invoices-section" class="bg-gray-800 p-4 lg:p-6 rounded-lg shadow-lg mt-6">
                    <h2 class="text-lg lg:text-xl font-bold text-gray-200 mb-4">Collector Invoices</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-gray-200 text-sm lg:text-base">
                            <thead class="border-b border-gray-700">
                                <tr>
                                    <th class="py-2 px-2 lg:px-4">Invoice ID</th>
                                    <th class="py-2 px-2 lg:px-4">User</th>
                                    <th class="py-2 px-2 lg:px-4">Shop</th>
                                    <th class="py-2 px-2 lg:px-4">Total Price</th>
                                    <th class="py-2 px-2 lg:px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="collector-invoices-body">
                                {{-- Empty state placeholder --}}
                                <tr id="empty-collector-invoices-message">
                                    <td colspan="5" class="py-4 px-4 text-center text-gray-400">
                                        <div class="flex flex-col items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M4 6h16M4 10h16M10 14h4" />
                                            </svg>
                                            <span>No invoices added to the collector</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="mt-6 flex justify-end space-x-4">
                    <form id="create-invoice-form">
                        @csrf
                        <input type="hidden" name="user_id" id="user_id">
                        <input type="hidden" name="total_price" id="total_price_input" value="0">
                        <input type="hidden" name="status" value="pending">

                        <x-primary-button id="create-invoice-btn">
                            {{ __('Create Invoice') }}
                        </x-primary-button>
                    </form>
                    <button id="cancel-invoice-btn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                        {{ __('Cancel Invoice') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal for Invoice Details --}}
        <div id="invoice-modal" class="fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center hidden">
            <div class="bg-gray-800 rounded-lg p-4 lg:p-6 w-full max-w-3xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg lg:text-xl font-bold text-gray-200">Invoice Details</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-200">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                <div id="invoice-details" class="text-sm lg:text-base text-gray-400">
                    <p><strong>User:</strong> <span id="invoice-user"></span></p>
                    <p><strong>Shop:</strong> <span id="invoice-shop"></span></p>
                    <p><strong>Total Products:</strong> <span id="invoice-total-products"></span></p>
                    <p><strong>Status:</strong> <span id="invoice-status"></span></p>
                    <p><strong>Total Items:</strong> <span id="invoice-total-items"></span></p>
                    <p><strong>Subtotal:</strong> <span id="invoice-subtotal"></span></p>
                    <p><strong>Advance:</strong><span id="invoice-advance"></span></p>
                    <p><strong>Total Price:</strong> <span id="invoice-total-price"></span></p>
                    <h4 class="mt-4 font-bold">Items:</h4>
                    <table class="w-full text-left text-gray-200 text-sm lg:text-base mt-4">
                        <thead class="border-b border-gray-700">
                            <tr>
                                <th class="py-2 px-2 lg:px-4">Product</th>
                                <th class="py-2 px-2 lg:px-4">Quantity</th>
                                <th class="py-2 px-2 lg:px-4">Price</th>
                            </tr>
                        </thead>
                        <tbody id="invoice-items-table-body">
                            {{-- Items will be dynamically loaded here --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Select Collector Modal --}}
        <div id="select-collector-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-3xl">
                <h2 class="text-xl font-bold text-gray-200 mb-4">Select Collector</h2>
                {{-- Search Bar --}}
                <div class="mb-4">
                    <x-input-label for="search-collector" :value="__('Search Collector')" />
                    <x-text-input id="search-collector" class="block mt-1 w-full" type="text" placeholder="Search by name, email, or phone" />
                </div>
                {{-- Collectors Table --}}
                <div class="overflow-x-auto relative">
                    <div id="collector-loading-spinner" class="flex justify-center items-center py-4 hidden">
                        <svg class="animate-spin h-8 w-8 text-gray-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </div>
                    <table class="w-full text-left text-gray-200">
                        <thead class="border-b border-gray-700">
                            <tr>
                                <th class="py-2 px-4">Name</th>
                                <th class="py-2 px-4">Email</th>
                                <th class="py-2 px-4">Phone</th>
                                <th class="py-2 px-4">Role</th>
                            </tr>
                        </thead>
                        <tbody id="collectors-table-body">
                            {{-- Dynamic content will be loaded here --}}
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-end mt-4">
                    <button id="close-collector-modal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

        <style>
            .loader {
                border-top-color: #3498db;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                to {
                    transform: rotate(360deg);
                }
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const statusFilter = document.getElementById('status-filter');
                const searchBar = document.getElementById('search-bar');
                const invoicesTableBody = document.getElementById('invoices-table-body');
                const loadingSpinner = document.getElementById('loading-spinner');
                const invoiceModal = document.getElementById('invoice-modal');
                const closeModal = document.getElementById('close-modal');
                const collectorInvoicesSection = document.getElementById('collector-invoices-section');
                const collectorInvoicesBody = document.getElementById('collector-invoices-body'); // Ensure this is declared only once

                const selectCollectorBtn = document.getElementById('select-collector-btn');
                const selectCollectorModal = document.getElementById('select-collector-modal');
                const closeCollectorModal = document.getElementById('close-collector-modal');
                const collectorsTableBody = document.getElementById('collectors-table-body');
                const collectorDetails = document.getElementById('collector-details');
                const collectorLoadingSpinner = document.getElementById('collector-loading-spinner');
                const searchCollectorInput = document.getElementById('search-collector');

                const cancelInvoiceBtn = document.getElementById('cancel-invoice-btn');

                cancelInvoiceBtn.addEventListener('click', function () {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This will cancel the invoice and navigate back to the dashboard.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, cancel it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('admin.dashboard') }}";
                        }
                    });
                });

                // Function to fetch and update the table content
                function fetchAndUpdateTable() {
                    const status = statusFilter.value;
                    const searchQuery = searchBar.value.toLowerCase();

                    // Show the spinner
                    loadingSpinner.classList.remove('hidden');

                    fetch(`{{ route('admin.filterInvoices') }}?status=${status}&search=${searchQuery}&no_pagination=true`, {
                            headers: {
                                'Accept': 'application/json',
                            },
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Failed to fetch invoices');
                            }
                            return response.json();
                        })
                        .then(responseData => {
                            console.log('Server response:', responseData); // Log the response for debugging

                            // Extract the data property from the paginated response
                            const data = responseData.data;

                            // Ensure data is an array before filtering
                            if (!Array.isArray(data)) {
                                console.error('Unexpected response format:', responseData);
                                invoicesTableBody.innerHTML = `
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="flex flex-col items-center">
                                                <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                                <p class="text-gray-400 mt-2">Unexpected response format. Please contact support.</p>
                                            </div>
                                        </td>
                                    </tr>
                                `;
                                return;
                            }

                            // Exclude invoices that already have a user_id or have a status of "completed"
                            const filteredData = data.filter(invoice => !invoice.user_id && invoice.status !== 'completed');

                            // Further filter by Invoice ID, Shop, or User
                            const finalData = filteredData.filter(invoice =>
                                invoice.id.toString().toLowerCase().includes(searchQuery) || // Search by Invoice ID
                                invoice.shop.name.toLowerCase().includes(searchQuery) ||    // Search by Shop name
                                invoice.user.name.toLowerCase().includes(searchQuery)     // Search by User name
                            );

                            if (finalData.length === 0) {
                                invoicesTableBody.innerHTML = `
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="flex flex-col items-center">
                                                <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                                <p class="text-gray-400 mt-2">No invoices found.</p>
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            } else {
                                invoicesTableBody.innerHTML = finalData.map(invoice => `
                                    <tr class="border-b border-gray-700">
                                        <td class="py-2 px-2 lg:px-4">${invoice.id}</td>
                                        <td class="py-2 px-2 lg:px-4">${invoice.user.name}</td>
                                        <td class="py-2 px-2 lg:px-4">${invoice.shop.name}</td>
                                        <td class="py-2 px-2 lg:px-4">${invoice.subtotal}</td>
                                        <td class="py-2 px-2 lg:px-4">${invoice.advance}</td>
                                        <td class="py-2 px-2 lg:px-4">${invoice.total_price}</td>
                                        <td class="py-2 px-2 lg:px-4">
                                            <span class="px-2 py-1 rounded-lg text-sm font-semibold ${
                                                invoice.status === 'pending' ? 'bg-yellow-500 text-black' :
                                                invoice.status === 'partial' ? 'bg-gray-500 text-black' :
                                                ''
                                            }">
                                                ${invoice.status.charAt(0).toUpperCase() + invoice.status.slice(1)}
                                            </span>
                                        </td>
                                        <td class="py-2 px-2 lg:px-4 flex gap-2">
                                            <button class="view-invoice-btn p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors" data-invoice-id="${invoice.id}">
                                                View
                                            </button>
                                            <button class="add-invoice-btn p-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                                Add
                                            </button>
                                        </td>
                                    </tr>
                                `).join('');
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching invoices:', error);
                            invoicesTableBody.innerHTML = `
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="flex flex-col items-center">
                                            <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                            <p class="text-gray-400 mt-2">Failed to load invoices. Please try again later.</p>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        })
                        .finally(() => {
                            // Hide the spinner
                            loadingSpinner.classList.add('hidden');
                        });
                }

                // Trigger search when dropdown changes
                statusFilter.addEventListener('change', fetchAndUpdateTable);

                // Trigger search when typing in the search bar
                searchBar.addEventListener('input', fetchAndUpdateTable);

                // Initial fetch to populate the table
                fetchAndUpdateTable();

                // Event listener for "View" buttons
                invoicesTableBody.addEventListener('click', function(event) {
                    if (event.target.matches('.view-invoice-btn')) {
                        const invoiceId = event.target.dataset.invoiceId; // Dynamically fetch the invoice ID
                        fetchInvoiceDetails(invoiceId);
                    }
                });

                // Event listener for "Add" buttons
                invoicesTableBody.addEventListener('click', function(event) {
                    if (event.target.matches('.add-invoice-btn')) {
                        const row = event.target.closest('tr');
                        const invoiceId = row.children[0].textContent;
                        const user = row.children[1].textContent;
                        const shop = row.children[2].textContent;
                        const totalPrice = row.children[5].textContent;

                        // Add the invoice to the collector invoices section
                        collectorInvoicesBody.innerHTML += `
                            <tr class="border-b border-gray-700" data-invoice-id="${invoiceId}">
                                <td class="py-2 px-2 lg:px-4">${invoiceId}</td>
                                <td class="py-2 px-2 lg:px-4">${user}</td>
                                <td class="py-2 px-2 lg:px-4">${shop}</td>
                                <td class="py-2 px-2 lg:px-4">${totalPrice}</td>
                                <td class="py-2 px-2 lg:px-4">
                                    <button class="remove-invoice-btn p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        `;

                        // Hide the row in the invoices table
                        row.classList.add('hidden');

                        // Show the collector invoices section
                        collectorInvoicesSection.classList.remove('hidden');
                        checkIfCollectorInvoicesTableIsEmpty(); // Update placeholder visibility
                    }
                });

                // Event listener for "Remove" buttons
                collectorInvoicesBody.addEventListener('click', function(event) {
                    if (event.target.matches('.remove-invoice-btn')) {
                        const row = event.target.closest('tr');
                        const invoiceId = row.dataset.invoiceId;

                        // Remove the row from the collector invoices table
                        row.remove();

                        // Show the corresponding row in the invoices table
                        const invoiceRow = Array.from(invoicesTableBody.children).find(
                            tr => tr.children[0]?.textContent === invoiceId
                        );
                        if (invoiceRow) {
                            invoiceRow.classList.remove('hidden');
                        }

                        // Hide the collector invoices section if no invoices remain
                        if (collectorInvoicesBody.children.length === 0) {
                            collectorInvoicesSection.classList.add('hidden');
                        }
                        checkIfCollectorInvoicesTableIsEmpty(); // Update placeholder visibility
                    }
                });

                function fetchInvoiceDetails(invoiceId) {
                    fetch(`/admin/invoices/${invoiceId}`, {
                            headers: {
                                'Accept': 'application/json',
                            },
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Failed to fetch invoice details');
                            }
                            return response.json();
                        })
                        .then(data => {
                            document.getElementById('invoice-user').textContent = data.user.name;
                            document.getElementById('invoice-shop').textContent = data.shop.name;
                            document.getElementById('invoice-total-products').textContent = data.total_products;
                            document.getElementById('invoice-total-items').textContent = data.total_items;
                            document.getElementById('invoice-subtotal').textContent = data.subtotal;
                            document.getElementById('invoice-advance').textContent = data.advance;
                            document.getElementById('invoice-total-price').textContent = data.total_price;
                            document.getElementById('invoice-status').textContent = data.status;

                            const itemsTableBody = document.getElementById('invoice-items-table-body');
                            itemsTableBody.innerHTML = data.items.map(item => `
                                <tr class="border-b border-gray-700">
                                    <td class="py-2 px-2 lg:px-4">${item.product ? item.product.name : 'Unknown Product'}</td>
                                    <td class="py-2 px-2 lg:px-4">${item.quantity}</td>
                                    <td class="py-2 px-2 lg:px-4">${item.price}</td>
                                </tr>
                            `).join('');

                            invoiceModal.classList.remove('hidden');
                            document.body.classList.add('overflow-hidden'); // Disable scrolling
                        })
                        .catch(error => {
                            console.error('Error fetching invoice details:', error);
                            alert('Failed to load invoice details. Please try again later.');
                        });
                }

                // Close modal when the "close" button is clicked
                closeModal.addEventListener('click', function () {
                    invoiceModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden'); // Re-enable scrolling
                });

                // Show modal
                selectCollectorBtn.addEventListener('click', function () {
                    selectCollectorModal.classList.remove('hidden');
                    fetchCollectors(); // Fetch collectors when the modal is opened
                });

                // Hide modal
                closeCollectorModal.addEventListener('click', function () {
                    selectCollectorModal.classList.add('hidden');
                });

                // Fetch collectors from the server
                function fetchCollectors(query = '') {
                    collectorLoadingSpinner.classList.remove('hidden'); // Show spinner
                    collectorsTableBody.innerHTML = ''; // Clear previous content
                    fetch(`{{ route('admin.filterUsers') }}?role=collector&search=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length === 0) {
                                collectorsTableBody.innerHTML = `
                                    <tr>
                                        <td colspan="4" class="py-2 px-4 text-center text-gray-400">No details found</td>
                                    </tr>
                                `;
                            } else {
                                collectorsTableBody.innerHTML = data.map(collector => `
                                    <tr class="border-b border-gray-700 hover:bg-gray-700 cursor-pointer" data-collector='${JSON.stringify(collector)}'>
                                        <td class="py-2 px-4">${collector.name}</td>
                                        <td class="py-2 px-4">${collector.email}</td>
                                        <td class="py-2 px-4">${collector.phone || 'N/A'}</td>
                                        <td class="py-2 px-4">${collector.role.charAt(0).toUpperCase() + collector.role.slice(1)}</td>
                                    </tr>
                                `).join('');
                            }

                            // Add click event to each row
                            document.querySelectorAll('#collectors-table-body tr').forEach(row => {
                                row.addEventListener('click', function () {
                                    const collector = JSON.parse(this.getAttribute('data-collector'));

                                    // Update collector details and hidden input
                                    collectorDetails.innerHTML = `
                                        <p><strong>Name:</strong> ${collector.name}</p>
                                        <p><strong>Email:</strong> ${collector.email}</p>
                                        <p><strong>Phone:</strong> ${collector.phone || 'N/A'}</p>
                                    `;
                                    collectorIdInput.value = collector.id; // Set the collector ID in the hidden input

                                    // Update button text
                                    selectCollectorBtn.innerHTML = `
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m0 0l3-3m-3 3l3 3" />
                                        </svg>
                                        Change Collector
                                    `;

                                    // Close the modal
                                    selectCollectorModal.classList.add('hidden');
                                });
                            });
                        })
                        .catch(error => console.error('Error fetching collectors:', error))
                        .finally(() => {
                            collectorLoadingSpinner.classList.add('hidden'); // Hide spinner
                        });
                }

                // Search functionality
                searchCollectorInput.addEventListener('input', function () {
                    const query = this.value.trim();
                    fetchCollectors(query);
                });

                const createInvoiceBtn = document.getElementById('create-invoice-btn');
                const collectorIdInput = document.getElementById('user_id');

                createInvoiceBtn.addEventListener('click', function (event) {
                    event.preventDefault();

                    const collectorId = collectorIdInput.value;
                    if (!collectorId) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: 'Please select a collector before creating the invoice.',
                            confirmButtonColor: '#d33',
                        });
                        return;
                    }

                    // Collect invoice IDs from the "Collector Invoices" table
                    const invoiceIds = Array.from(collectorInvoicesBody.querySelectorAll('tr[data-invoice-id]'))
                        .map(row => row.dataset.invoiceId);

                    if (invoiceIds.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: 'Please add at least one invoice to the collector.',
                            confirmButtonColor: '#d33',
                        });
                        return;
                    }

                    fetch('{{ route('admin.storeInvoiceCollector') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            user_id: collectorId,
                            invoices: invoiceIds, // Include the invoices array
                        }),
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            const pdfUrl = `{{ route('admin.collectorInvoicePdf', ['collectorId' => '__ID__']) }}`
                                .replace('__ID__', collectorId) + `?invoices=${invoiceIds.join(',')}`;
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: data.message,
                                confirmButtonColor: '#3085d6',
                            }).then(() => {
                                showInvoicePdfModal(pdfUrl); // Show the PDF modal
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: error.message || 'An unexpected error occurred. Please try again.',
                            confirmButtonColor: '#d33',
                        });
                    });
                });

                const invoicePdfModal = document.getElementById('invoice-pdf-modal');
                const invoicePdfFrame = document.getElementById('invoice-pdf-frame');
                const downloadInvoiceBtn = document.getElementById('download-invoice-btn');
                const printInvoiceBtn = document.getElementById('print-invoice-btn');
                const closeInvoiceModal = document.getElementById('close-invoice-modal');

                // Show the modal with the PDF
                function showInvoicePdfModal(pdfUrl) {
                    invoicePdfFrame.src = pdfUrl;
                    invoicePdfModal.classList.remove('hidden');

                    // Set download button functionality
                    downloadInvoiceBtn.onclick = function () {
                        const link = document.createElement('a');
                        link.href = pdfUrl;
                        link.download = 'collector_invoice.pdf';
                        link.click();
                    };

                    // Set print button functionality
                    printInvoiceBtn.onclick = function () {
                        const printWindow = window.open(pdfUrl, '_blank');
                        printWindow.print();
                    };
                }

                // Close the modal
                closeInvoiceModal.addEventListener('click', function () {
                    invoicePdfModal.classList.add('hidden');
                    invoicePdfFrame.src = ''; // Clear the iframe source
                });

                // Function to check if the collector invoices table is empty
                function checkIfCollectorInvoicesTableIsEmpty() {
                    const emptyCollectorInvoicesMessage = document.getElementById('empty-collector-invoices-message');
                    const hasInvoices = collectorInvoicesBody.querySelectorAll('tr:not(#empty-collector-invoices-message)').length > 0;

                    if (hasInvoices) {
                        emptyCollectorInvoicesMessage.style.display = 'none'; // Hide the placeholder
                    } else {
                        emptyCollectorInvoicesMessage.style.display = 'table-row'; // Show the placeholder
                    }
                }

                // Initial check for empty table
                checkIfCollectorInvoicesTableIsEmpty();

                // Event listener for "Add" buttons
                invoicesTableBody.addEventListener('click', function (event) {
                    if (event.target.matches('.add-invoice-btn')) {
                        // ...existing code to add invoice to collector table...
                        checkIfCollectorInvoicesTableIsEmpty(); // Update placeholder visibility
                    }
                });

                // Event listener for "Remove" buttons
                collectorInvoicesBody.addEventListener('click', function (event) {
                    if (event.target.matches('.remove-invoice-btn')) {
                        // ...existing code to remove invoice from collector table...
                        checkIfCollectorInvoicesTableIsEmpty(); // Update placeholder visibility
                    }
                });
            });
        </script>

        {{-- Modal for Invoice PDF --}}
        <div id="invoice-pdf-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-3xl">
                <h2 class="text-xl font-bold text-gray-200 mb-4">Collector Invoice Created Successfully</h2>
                <iframe id="invoice-pdf-frame" src="" class="w-full h-96 border border-gray-700 rounded-lg"></iframe>
                <div class="flex justify-end mt-4 space-x-4">
                    <button id="download-invoice-btn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Download
                    </button>
                    <button id="print-invoice-btn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                        Print
                    </button>
                    <button id="close-invoice-modal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </body>
</x-app-layout>
