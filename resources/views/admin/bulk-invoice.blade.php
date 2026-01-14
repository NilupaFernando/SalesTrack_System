{{-- filepath: /F:/RedCode Projects/RC-SalesTrackSystem/resources/views/admin/bulk-invoice.blade.php --}}
<x-app-layout>
    <body class="bg-gray-900 text-gray-200">
        <div class="flex flex-col lg:flex-row min-h-screen">
            <x-sidebar />
            <div class="flex-1 p-4 lg:p-8">
                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-8">
                    <div>
                        <h2 class="text-2xl lg:text-3xl font-bold text-gray-200">Bulk Invoice Creation</h2>
                        <p class="text-gray-400 mt-1">Create multiple invoices by selecting users and adding invoice details.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-2 mb-8">
                    {{-- Left column: User and Shop search cards --}}
                    <div class="flex flex-col gap-8">
                        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 shadow-xl">
                            <h4 class="text-lg font-bold text-blue-300 mb-4">Search User</h4>
                            <input id="search-user" type="text" placeholder="Search by name, email, or phone"
                                class="block w-full mb-4 px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" />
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
                                    readonly />
                            </div>
                            <input type="hidden" id="user-id" name="user_id" />
                        </div>
                        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 shadow-xl">
                            <h4 class="text-lg font-bold text-blue-300 mb-4">Search Shop</h4>
                            <input id="search-shop" type="text" placeholder="Search by name or phone"
                                class="block w-full mb-4 px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" />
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
                                    readonly />
                            </div>
                            <input type="hidden" id="shop-id" name="shop_id" />
                        </div>
                    </div>
                    {{-- Right column: Invoice fields --}}
                    <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 shadow-xl">
                        <form id="bulk-invoice-form" class="flex flex-col gap-4">
                            <div class="mb-4">
                                <label for="invoice-number" class="block text-sm font-medium text-gray-400">Invoice ID</label>
                                <input id="invoice-number" name="invoice_number" type="text"
                                    class="block w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                    required />
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="subtotal" class="block text-sm font-medium text-gray-400">Subtotal</label>
                                    <input id="subtotal" name="subtotal" type="number" step="0.01"
                                        class="block w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                        required />
                                </div>
                                <div>
                                    <label for="advance" class="block text-sm font-medium text-gray-400">Advance</label>
                                    <input id="advance" name="advance" type="number" step="0.01"
                                        class="block w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" />
                                </div>
                            </div>
                            <div id="payment-method-wrapper" class="mb-4 hidden">
                                <label for="payment-method" class="block text-sm font-medium text-gray-400">Payment Method</label>
                                <select id="payment-method" name="payment_method"
                                    class="block w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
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
                                        class="block w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                        readonly />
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
                                        <label for="cheque-number" class="block text-sm font-medium text-gray-400">Cheque Number</label>
                                        <input id="cheque-number" name="cheque_number" type="text"
                                            class="block w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" />
                                    </div>
                                    <div>
                                        <label for="cheque-date" class="block text-sm font-medium text-gray-400">Cheque Date</label>
                                        <input id="cheque-date" name="cheque_date" type="date"
                                            class="block w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" />
                                    </div>
                                    <div>
                                        <label for="cheque-amount" class="block text-sm font-medium text-gray-400">Cheque Amount</label>
                                        <input id="cheque-amount" name="cheque_amount" type="number" step="0.01"
                                            class="block w-full px-4 py-2 bg-gray-900 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition" />
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row justify-end mt-8 gap-4">
                                <button type="button" id="add-invoice-btn"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold shadow w-full sm:w-auto">
                                    Add Invoice
                                </button>
                            </div>
                            {{-- Bulk Invoice Instructions --}}
                            <div class="mt-6 flex justify-center">
                                <div class="border-2 border-yellow-700 text-yellow-700 rounded-lg px-6 py-4 max-w-md text-sm font-semibold">
                                    <span class="block mb-2 text-yellow-700 font-bold">How to create a bulk invoice:</span>
                                    <ul class="list-disc pl-5">
                                        <li>Select a user and shop from the left panels.</li>
                                        <li>Enter invoice details (Invoice ID, Subtotal, Advance, etc.).</li>
                                        <li>Click <span class="font-bold">Add Invoice</span> to add it to the list below.</li>
                                        <li>Repeat for each invoice you want to add.</li>
                                        <li>When ready, click <span class="font-bold">Create Invoices</span> to save all invoices and preview the PDF.</li>
                                    </ul>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="mt-10 bg-gray-800 p-4 lg:p-6 rounded-2xl border border-gray-700 shadow-xl overflow-x-auto">
                    <h3 class="text-xl font-bold text-blue-300 mb-6">Invoices</h3>
                    <div class="w-full overflow-x-auto">
                        <table class="min-w-[600px] w-full text-left text-gray-200">
                            <thead class="bg-gray-900 border-b border-gray-700">
                                <tr>
                                    <th class="py-3 px-4">User</th>
                                    <th class="py-3 px-4">Invoice ID</th>
                                    <th class="py-3 px-4">Subtotal</th>
                                    <th class="py-3 px-4">Advance</th>
                                    <th class="py-3 px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="invoice-table-body">
                                <tr>
                                    <td colspan="5" class="text-center py-6 text-gray-400">No invoices added.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row gap-4 py-6 justify-end px-4 lg:px-10 bg-gray-900">
                    <button id="create-invoices-btn"
                        class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-md w-full md:w-auto">
                        Create Invoices
                    </button>
                    <button id="cancel-invoices-btn"
                        class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md w-full md:w-auto">
                        Cancel Invoices
                    </button>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const addInvoiceBtn = document.getElementById('add-invoice-btn');
                const invoiceTableBody = document.getElementById('invoice-table-body');
                const selectedUserField = document.getElementById('selected-user');
                const userIdField = document.getElementById('user-id');
                const selectedShopField = document.getElementById('selected-shop');
                const shopIdField = document.getElementById('shop-id');
                const invoiceNumberField = document.getElementById('invoice-number');
                const subtotalField = document.getElementById('subtotal');
                const advanceField = document.getElementById('advance');

                // Add invoice to the table
                addInvoiceBtn.addEventListener('click', function() {
                    const userName = selectedUserField.value.trim();
                    const userId = userIdField.value.trim();
                    const shopName = selectedShopField.value.trim();
                    const shopId = shopIdField.value.trim();
                    const invoiceNumber = invoiceNumberField.value.trim();
                    const subtotal = subtotalField.value.trim();
                    const advance = advanceField.value.trim();

                    // Log the added data
                    console.log({
                        userName,
                        userId,
                        shopName,
                        shopId,
                        invoiceNumber,
                        subtotal,
                        advance: advance || '0.00'
                    });

                    // Validate required fields
                    if (!userName || !userId || !shopName || !shopId || !invoiceNumber || !subtotal) {
                        Swal.fire('Error', 'Please fill in all required fields.', 'error');
                        return;
                    }

                    // Ensure subtotal is a valid number
                    if (isNaN(parseFloat(subtotal)) || parseFloat(subtotal) <= 0) {
                        Swal.fire('Error', 'Subtotal must be a valid positive number.', 'error');
                        return;
                    }

                    // Ensure advance is a valid number (optional field)
                    if (advance && (isNaN(parseFloat(advance)) || parseFloat(advance) < 0)) {
                        Swal.fire('Error', 'Advance must be a valid non-negative number.', 'error');
                        return;
                    }

                    const row = document.createElement('tr');
                    // Add hidden user_id and shop_id to the row for backend use
                    row.innerHTML = `
                        <td class="py-2 px-4" data-user-id="${userId}">${userName}</td>
                        <td class="py-2 px-4">${invoiceNumber}</td>
                        <td class="py-2 px-4">${subtotal}</td>
                        <td class="py-2 px-4">${advance || '0.00'}</td>
                        <td class="py-2 px-4" data-shop-id="${shopId}">
                            <button class="remove-invoice-btn px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                Remove
                            </button>
                        </td>
                    `;

                    // Remove "No invoices added" row if it exists
                    const noInvoicesRow = invoiceTableBody.querySelector('tr');
                    if (noInvoicesRow && noInvoicesRow.children.length === 1) {
                        invoiceTableBody.innerHTML = '';
                    }

                    invoiceTableBody.appendChild(row);

                    // Clear form fields
                    invoiceNumberField.value = '';
                    subtotalField.value = '';
                    advanceField.value = '';
                });

                // Remove invoice from the table
                invoiceTableBody.addEventListener('click', function(event) {
                    if (event.target.classList.contains('remove-invoice-btn')) {
                        const row = event.target.closest('tr');
                        row.remove();

                        // If no rows are left, show "No invoices added" message
                        if (invoiceTableBody.children.length === 0) {
                            invoiceTableBody.innerHTML = `
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-gray-400">No invoices added.</td>
                                </tr>
                            `;
                        }
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const searchUserInput = document.getElementById('search-user');
                const userTableBody = document.getElementById('user-table-body');
                const userLoadingSpinner = document.getElementById('user-loading-spinner');
                const selectedUserField = document.getElementById('selected-user');
                const userDetails = document.getElementById('user-details');
                const userNameField = document.getElementById('user-name');
                const userEmailField = document.getElementById('user-email');
                const userPhoneField = document.getElementById('user-phone');
                const userRoleField = document.getElementById('user-role');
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
                                <tr class="border-b border-gray-700 hover:bg-gray-700 cursor-pointer" data-user-id="${user.id}" data-user-name="${user.name}" data-user-email="${user.email}" data-user-phone="${user.phone || 'N/A'}" data-user-address="${user.role || 'N/A'}">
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
                        document.getElementById('user-id').value = selectedUserId; // Set shop_id hidden input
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

            document.addEventListener('DOMContentLoaded', function() {
                const createInvoicesBtn = document.getElementById('create-invoices-btn');
                const cancelInvoicesBtn = document.getElementById('cancel-invoices-btn');
                const invoiceTableBody = document.getElementById('invoice-table-body');

                // Handle "Cancel Invoices" button click
                cancelInvoicesBtn.addEventListener('click', function() {
                    window.location.href = "{{ route('admin.dashboard') }}"; // Navigate to the admin dashboard
                });

                // Handle "Create Invoices" button click
                createInvoicesBtn.addEventListener('click', function() {
                    const rows = invoiceTableBody.querySelectorAll('tr');
                    const invoices = [];

                    rows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells.length > 1) {
                            // Extract user_id and shop_id from data attributes
                            const userId = cells[0].getAttribute('data-user-id');
                            const shopId = cells[4].getAttribute('data-shop-id');
                            const paymentMethod = document.getElementById('payment-method').value;
                            const chequeNumber = document.getElementById('cheque-number')?.value || null;
                            const chequeDate = document.getElementById('cheque-date')?.value || null;
                            const chequeAmount = document.getElementById('cheque-amount')?.value || null;

                            invoices.push({
                                user_id: userId,
                                shop_id: shopId,
                                user_name: cells[0].textContent.trim(),
                                invoice_number: cells[1].textContent.trim(),
                                subtotal: parseFloat(cells[2].textContent.trim()),
                                advance: parseFloat(cells[3].textContent.trim()) || 0,
                                payment_method: paymentMethod,
                                cheque_number: paymentMethod === 'cheque' ? chequeNumber : null,
                                cheque_date: paymentMethod === 'cheque' ? chequeDate : null,
                                cheque_amount: paymentMethod === 'cheque' ? parseFloat(chequeAmount) : null,
                            });
                        }
                    });

                    if (invoices.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No invoices to create.',
                            background: '#22223b',
                            color: '#e2e8f0',
                            confirmButtonColor: '#2563eb',
                        });
                        return;
                    }

                    fetch("{{ route('admin.invoices.storeBulk') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({ invoices }),
                    })
                    .then(response => response.json())
                    .then(function(data) {
                        if (data.success) {
                            // Only after successful save, fetch IDs and show PDF preview
                            const invoiceNumbers = invoices.map(inv => inv.invoice_number);
                            fetch(`{{ route('admin.getInvoiceIdsByNumbers') }}?invoice_numbers=${invoiceNumbers.join(',')}`, {
                                headers: { 'Accept': 'application/json' }
                            })
                            .then(res => res.json())
                            .then(idsData => {
                                if (idsData.success && Array.isArray(idsData.ids) && idsData.ids.length > 0) {
                                    const pdfUrl = `/admin/invoices/bulk/pdf?ids=${idsData.ids.join(',')}`;
                                    Swal.fire({
                                        title: 'Invoices Created',
                                        html: `
                                            <div style="position:relative;height:500px;">
                                                <button id="close-pdf-popup-btn" style="position:absolute;top:8px;right:8px;background:#22223b;color:#fff;border:none;font-size:1.5rem;line-height:1;width:36px;height:36px;border-radius:50%;cursor:pointer;z-index:10;">&times;</button>
                                                <div id="pdf-spinner-overlay" style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(34,34,59,0.7);display:flex;align-items:center;justify-content:center;z-index:9;">
                                                    <div>
                                                        <svg class="animate-spin" style="height:48px;width:48px;color:#60a5fa;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                                        </svg>
                                                        <div style="color:#e0e7ef;text-align:center;margin-top:12px;">Loading PDF preview...</div>
                                                    </div>
                                                </div>
                                                <iframe id="bulk-pdf-iframe" src="${pdfUrl}" style="width:100%;height:100%;border-radius:12px;border:1px solid #374151;z-index:8;"></iframe>
                                            </div>
                                            <div class="flex justify-center gap-4 mt-4">
                                                <button id="save-pdf-btn" class="swal2-confirm bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Save PDF</button>
                                                <button id="print-pdf-btn" class="swal2-confirm bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Print PDF</button>
                                            </div>
                                        `,
                                        showConfirmButton: false,
                                        showCancelButton: false,
                                        width: 700,
                                        background: '#22223b',
                                        color: '#e2e8f0',
                                        didOpen: () => {
                                            document.getElementById('save-pdf-btn').onclick = function() {
                                                const link = document.createElement('a');
                                                link.href = pdfUrl + '&download=1';
                                                link.download = 'bulk_invoices.pdf';
                                                link.click();
                                            };
                                            document.getElementById('print-pdf-btn').onclick = function() {
                                                window.open(pdfUrl, '_blank');
                                            };
                                            document.getElementById('close-pdf-popup-btn').onclick = function() {
                                                Swal.close();
                                                window.location.reload();
                                            };
                                            // Spinner logic
                                            const iframe = document.getElementById('bulk-pdf-iframe');
                                            const spinner = document.getElementById('pdf-spinner-overlay');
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
                                        title: 'Invoices Created',
                                        text: 'Invoices created successfully, but PDF preview is unavailable.',
                                        background: '#22223b',
                                        color: '#e2e8f0',
                                        confirmButtonColor: '#2563eb',
                                    }).then(() => {
                                        window.location.reload();
                                    });
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Failed to create invoices.',
                                background: '#22223b',
                                color: '#e2e8f0',
                                confirmButtonColor: '#2563eb',
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred.',
                            background: '#22223b',
                            color: '#e2e8f0',
                            confirmButtonColor: '#2563eb',
                        });
                    });
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const addInvoiceForm = document.getElementById('bulk-invoice-form');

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
        </script>
    </body>
</x-app-layout>

