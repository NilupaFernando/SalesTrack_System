<x-app-layout>
    <body class="bg-gray-900 text-gray-200">
        <div class="flex flex-col lg:flex-row min-h-screen">
            {{-- Include Sidebar Component --}}
            <x-sidebar />

            {{-- Main Content --}}
            <div class="flex-1 p-8">
                <h1 class="text-3xl font-bold text-gray-200 mb-4">Create Invoice</h1>
                <p class="text-gray-400 mb-6">Select a driver and a shop to create an invoice.</p>

                {{-- Cards Section --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Driver Card --}}
                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
                        <h2 class="text-xl font-bold text-gray-200 mb-4">Driver</h2>
                        <div id="driver-details" class="text-gray-400">
                            <p>No driver selected.</p>
                        </div>
                        <button id="select-driver-btn" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Select Driver
                        </button>
                    </div>

                    {{-- Shop Card --}}
                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
                        <h2 class="text-xl font-bold text-gray-200 mb-4">Shop</h2>
                        <div id="shop-details" class="text-gray-400">
                            <p>No shop selected.</p>
                        </div>
                        <button id="select-shop-btn" class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Select Shop
                        </button>
                    </div>
                </div>

                {{-- Divider --}}
                <hr class="border-gray-700 my-6">

                {{-- Product Section --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Product Card --}}
                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
                        <h2 class="text-xl font-bold text-gray-200 mb-4">Product</h2>
                        <div id="product-details" class="text-gray-400">
                            <p>No product selected.</p>
                        </div>
                        <button id="select-product-btn" class="mt-4 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Select Product
                        </button>
                    </div>

                    {{-- Quantity Card --}}
                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
                        <h2 class="text-xl font-bold text-gray-200 mb-4">Add Quantity</h2>
                        <div class="mb-4">
                            <x-input-label for="quantity" :value="__('Quantity')" />
                            <x-text-input id="quantity" class="block mt-1 w-full" type="number" name="quantity" min="1" required />
                        </div>
                        <div class="flex justify-end">
                            <button id="add-product-btn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                Add
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Product Table --}}
                <div class="mt-6">
                    <h2 class="text-xl font-bold text-gray-200 mb-4">Invoice Items</h2>
                    <div class="overflow-x-auto relative bg-gray-800 p-6 rounded-lg shadow-lg">
                        <table class="w-full text-left text-gray-200">
                            <thead class="border-b border-gray-700">
                                <tr>
                                    <th class="py-2 px-4">Product Name</th>
                                    <th class="py-2 px-4">Unit Price</th>
                                    <th class="py-2 px-4">Quantity</th>
                                    <th class="py-2 px-4">Total Price</th>
                                    <th class="py-2 px-4">Action</th>
                                </tr>
                            </thead>
                            <tbody id="invoice-items-table-body">
                                {{-- Dynamic content will be loaded here --}}
                                <tr id="empty-table-message">
                                    <td colspan="5" class="py-4 px-4 text-center text-gray-400">
                                        <div class="flex flex-col items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M4 6h16M4 10h16M10 14h4" />
                                            </svg>
                                            <span>Add products to the invoice</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6">
                    <h2 class="text-xl font-bold text-gray-200 mb-4">Invoice Summary</h2>
                    <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <div>
                                <p class="text-gray-400">Total Products</p>
                                <p id="total-products" class="text-2xl font-bold text-gray-200">0</p>
                            </div>
                            <div>
                                <p class="text-gray-400">Total Items</p>
                                <p id="total-items" class="text-2xl font-bold text-gray-200">0</p>
                            </div>
                            <div>
                                <p class="text-gray-400">Subtotal</p>
                                <p id="subtotal" class="text-2xl font-bold text-gray-200">Rs 0.00</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="mt-6 flex justify-end space-x-4">
                    <form id="create-invoice-form">
                        @csrf
                        <input type="hidden" name="driver_id" id="driver_id">
                        <input type="hidden" name="shop_id" id="shop_id">
                        <input type="hidden" name="total_products" id="total_products_input">
                        <input type="hidden" name="total_items" id="total_items_input">
                        <input type="hidden" name="subtotal" id="subtotal_input">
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

        {{-- Select Driver Modal --}}
        <div id="select-driver-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-3xl">
                <h2 class="text-xl font-bold text-gray-200 mb-4">Select Driver</h2>
                {{-- Search Bar --}}
                <div class="mb-4">
                    <x-input-label for="search-driver" :value="__('Search Driver')" />
                    <x-text-input id="search-driver" class="block mt-1 w-full" type="text" placeholder="Search by name, email, or phone" />
                </div>
                {{-- Drivers Table --}}
                <div class="overflow-x-auto relative">
                    <div id="loading-spinner" class="flex justify-center items-center py-4 hidden">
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
                        <tbody id="drivers-table-body">
                            {{-- Dynamic content will be loaded here --}}
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-end mt-4">
                    <button id="close-driver-modal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

        {{-- Select Shop Modal --}}
        <div id="select-shop-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-3xl">
                <h2 class="text-xl font-bold text-gray-200 mb-4">Select Shop</h2>
                {{-- Search Bar --}}
                <div class="mb-4">
                    <x-input-label for="search-shop" :value="__('Search Shop')" />
                    <x-text-input id="search-shop" class="block mt-1 w-full" type="text" placeholder="Search by name or address" />
                </div>
                {{-- Shops Table --}}
                <div class="overflow-x-auto relative">
                    <div id="shop-loading-spinner" class="flex justify-center items-center py-4 hidden">
                        <svg class="animate-spin h-8 w-8 text-gray-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </div>
                    <table class="w-full text-left text-gray-200">
                        <thead class="border-b border-gray-700">
                            <tr>
                                <th class="py-2 px-4">Name</th>
                                <th class="py-2 px-4">Address</th>
                                <th class="py-2 px-4">Phone</th>
                            </tr>
                        </thead>
                        <tbody id="shops-table-body">
                            {{-- Dynamic content will be loaded here --}}
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-end mt-4">
                    <button id="close-shop-modal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

        {{-- Select Product Modal --}}
        <div id="select-product-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-3xl">
                <h2 class="text-xl font-bold text-gray-200 mb-4">Select Product</h2>
                {{-- Search Bar --}}
                <div class="mb-4">
                    <x-input-label for="search-product" :value="__('Search Product')" />
                    <x-text-input id="search-product" class="block mt-1 w-full" type="text" placeholder="Search by name or description" />
                </div>
                {{-- Products Table --}}
                <div class="overflow-x-auto relative">
                    <div id="product-loading-spinner" class="flex justify-center items-center py-4 hidden">
                        <svg class="animate-spin h-8 w-8 text-gray-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </div>
                    <table class="w-full text-left text-gray-200">
                        <thead class="border-b border-gray-700">
                            <tr>
                                <th class="py-2 px-4">Name</th>
                                <th class="py-2 px-4">Description</th>
                                <th class="py-2 px-4">Price</th>
                            </tr>
                        </thead>
                        <tbody id="products-table-body">
                            {{-- Dynamic content will be loaded here --}}
                            <tr id="no-products-found" class="hidden">
                                <td colspan="3" class="py-2 px-4 text-center text-gray-400">No details found</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-end mt-4">
                    <button id="close-product-modal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal for Invoice PDF --}}
        <div id="invoice-pdf-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-3xl">
                <h2 class="text-xl font-bold text-gray-200 mb-4">Invoice Created Successfully</h2>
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

        {{-- Include SweetAlert --}}
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: '{{ session('success') }}',
                        confirmButtonColor: '#3085d6',
                    });
                });
            </script>
        @endif

        @if (session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: '{{ session('error') }}',
                        confirmButtonColor: '#d33',
                    });
                });
            </script>
        @endif

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const driverIdInput = document.getElementById('driver_id');
                const shopIdInput = document.getElementById('shop_id');
                const selectDriverBtn = document.getElementById('select-driver-btn');
                const selectShopBtn = document.getElementById('select-shop-btn');
                const selectDriverModal = document.getElementById('select-driver-modal');
                const closeDriverModal = document.getElementById('close-driver-modal');
                const driversTableBody = document.getElementById('drivers-table-body');
                const driverDetails = document.getElementById('driver-details');
                const loadingSpinner = document.getElementById('loading-spinner');

                const selectShopModal = document.getElementById('select-shop-modal');
                const closeShopModal = document.getElementById('close-shop-modal');
                const shopsTableBody = document.getElementById('shops-table-body');
                const shopDetails = document.getElementById('shop-details');
                const shopLoadingSpinner = document.getElementById('shop-loading-spinner');

                const selectProductBtn = document.getElementById('select-product-btn');
                const productDetails = document.getElementById('product-details');
                const quantityInput = document.getElementById('quantity');
                const addProductBtn = document.getElementById('add-product-btn');
                const invoiceItemsTableBody = document.getElementById('invoice-items-table-body');
                const selectProductModal = document.getElementById('select-product-modal');
                const closeProductModal = document.getElementById('close-product-modal');
                const searchProductInput = document.getElementById('search-product');
                const productsTableBody = document.getElementById('products-table-body');
                const productLoadingSpinner = document.getElementById('product-loading-spinner');
                const noProductsFound = document.getElementById('no-products-found');

                const searchDriverInput = document.getElementById('search-driver');
                const searchShopInput = document.getElementById('search-shop');

                const emptyTableMessage = document.getElementById('empty-table-message');

                let selectedProduct = null;

                // Format price to Rs 100.00 format
                function formatPrice(price) {
                    if (isNaN(price)) {
                        return 'Rs 0.00'; // Fallback for invalid price
                    }
                    return `Rs ${price.toFixed(2)}`;
                }

                // Show modal
                selectDriverBtn.addEventListener('click', function () {
                    selectDriverModal.classList.remove('hidden');
                    fetchDrivers(); // Fetch drivers when the modal is opened
                });

                selectShopBtn.addEventListener('click', function () {
                    selectShopModal.classList.remove('hidden');
                    fetchShops(); // Fetch shops when the modal is opened
                });

                selectProductBtn.addEventListener('click', function () {
                    selectProductModal.classList.remove('hidden');
                    fetchProducts(); // Fetch products when the modal is opened
                });

                // Hide modal
                closeDriverModal.addEventListener('click', function () {
                    selectDriverModal.classList.add('hidden');
                });

                closeShopModal.addEventListener('click', function () {
                    selectShopModal.classList.add('hidden');
                });

                closeProductModal.addEventListener('click', function () {
                    selectProductModal.classList.add('hidden');
                });

                // Fetch drivers from the server
                function fetchDrivers(query = '') {
                    loadingSpinner.classList.remove('hidden'); // Show spinner
                    driversTableBody.innerHTML = ''; // Clear previous content
                    fetch(`{{ route('admin.filterUsers') }}?role=driver&search=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length === 0) {
                                driversTableBody.innerHTML = `
                                    <tr>
                                        <td colspan="4" class="py-2 px-4 text-center text-gray-400">No details found</td>
                                    </tr>
                                `;
                            } else {
                                driversTableBody.innerHTML = data.map(driver => `
                                    <tr class="border-b border-gray-700 hover:bg-gray-700 cursor-pointer" data-driver='${JSON.stringify(driver)}'>
                                        <td class="py-2 px-4">${driver.name}</td>
                                        <td class="py-2 px-4">${driver.email}</td>
                                        <td class="py-2 px-4">${driver.phone || 'N/A'}</td>
                                        <td class="py-2 px-4">${driver.role.charAt(0).toUpperCase() + driver.role.slice(1)}</td>
                                    </tr>
                                `).join('');
                            }

                            // Add click event to each row
                            document.querySelectorAll('#drivers-table-body tr').forEach(row => {
                                row.addEventListener('click', function () {
                                    const driver = JSON.parse(this.getAttribute('data-driver'));
                                    driverDetails.innerHTML = `
                                        <p><strong>Name:</strong> ${driver.name}</p>
                                        <p><strong>Email:</strong> ${driver.email}</p>
                                        <p><strong>Phone:</strong> ${driver.phone || 'N/A'}</p>
                                    `;
                                    selectDriverModal.classList.add('hidden'); // Close the modal
                                    selectDriverBtn.innerHTML = `
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m0 0l3-3m-3 3l3 3" />
                                        </svg>
                                        Change Driver
                                    `;
                                });
                            });
                        })
                        .catch(error => console.error('Error fetching drivers:', error))
                        .finally(() => {
                            loadingSpinner.classList.add('hidden'); // Hide spinner
                        });
                }

                // Fetch shops from the server
                function fetchShops(query = '') {
                    shopLoadingSpinner.classList.remove('hidden'); // Show spinner
                    shopsTableBody.innerHTML = ''; // Clear previous content
                    fetch(`{{ route('shops.fetch') }}?search=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length === 0) {
                                shopsTableBody.innerHTML = `
                                    <tr>
                                        <td colspan="3" class="py-2 px-4 text-center text-gray-400">No details found</td>
                                    </tr>
                                `;
                            } else {
                                shopsTableBody.innerHTML = data.map(shop => `
                                    <tr class="border-b border-gray-700 hover:bg-gray-700 cursor-pointer" data-shop='${JSON.stringify(shop)}'>
                                        <td class="py-2 px-4">${shop.name}</td>
                                        <td class="py-2 px-4">${shop.address}</td>
                                        <td class="py-2 px-4">${shop.phone || 'N/A'}</td>
                                    </tr>
                                `).join('');
                            }

                            // Add click event to each row
                            document.querySelectorAll('#shops-table-body tr').forEach(row => {
                                row.addEventListener('click', function () {
                                    const shop = JSON.parse(this.getAttribute('data-shop'));
                                    shopDetails.innerHTML = `
                                        <p><strong>Name:</strong> ${shop.name}</p>
                                        <p><strong>Address:</strong> ${shop.address}</p>
                                        <p><strong>Phone:</strong> ${shop.phone || 'N/A'}</p>
                                    `;
                                    selectShopModal.classList.add('hidden'); // Close the modal
                                    selectShopBtn.innerHTML = `
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m0 0l3-3m-3 3l3 3" />
                                        </svg>
                                        Change Shop
                                    `;
                                });
                            });
                        })
                        .catch(error => console.error('Error fetching shops:', error))
                        .finally(() => {
                            shopLoadingSpinner.classList.add('hidden'); // Hide spinner
                        });
                }

                // Fetch products from the server
                function fetchProducts(query = '') {
                    productLoadingSpinner.classList.remove('hidden'); // Show spinner
                    productsTableBody.innerHTML = ''; // Clear previous content
                    fetch(`{{ route('products.fetch') }}?search=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length === 0) {
                                productsTableBody.innerHTML = `
                                    <tr>
                                        <td colspan="3" class="py-2 px-4 text-center text-gray-400">No details found</td>
                                    </tr>
                                `;
                            } else {
                                productsTableBody.innerHTML = data.map(product => {
                                    const price = parseFloat(product.price); // Ensure price is a number
                                    return `
                                        <tr class="border-b border-gray-700 hover:bg-gray-700 cursor-pointer"
                                            data-product-id="${product.id}"
                                            data-product-name="${product.name}"
                                            data-product-price="${price}">
                                            <td class="py-2 px-4">${product.name}</td>
                                            <td class="py-2 px-4">${product.description || 'N/A'}</td>
                                            <td class="py-2 px-4">${formatPrice(price)}</td>
                                        </tr>
                                    `;
                                }).join('');
                            }

                            // Add click event to each row
                            document.querySelectorAll('#products-table-body tr').forEach(row => {
                                row.addEventListener('click', function () {
                                    const productId = parseInt(this.getAttribute('data-product-id'), 10);
                                    const productName = this.getAttribute('data-product-name');
                                    const productPrice = parseFloat(this.getAttribute('data-product-price'));

                                    if (!isNaN(productId)) {
                                        selectedProduct = { id: productId, name: productName, price: productPrice };
                                        productDetails.innerHTML = `
                                            <p><strong>Name:</strong> ${selectedProduct.name}</p>
                                            <p><strong>Price:</strong> ${formatPrice(selectedProduct.price)}</p>
                                        `;
                                        selectProductModal.classList.add('hidden'); // Close the modal
                                        selectProductBtn.innerHTML = `
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m0 0l3-3m-3 3l3 3" />
                                            </svg>
                                            Change Product
                                        `;
                                    } else {
                                        alert('Invalid product selected.');
                                    }
                                });
                            });
                        })
                        .catch(error => console.error('Error fetching products:', error))
                        .finally(() => {
                            productLoadingSpinner.classList.add('hidden'); // Hide spinner
                        });
                }

                // Handle adding product to the invoice
                addProductBtn.addEventListener('click', function () {
                    if (!selectedProduct || isNaN(selectedProduct.id)) {
                        alert('Please select a valid product first.');
                        return;
                    }

                    const quantity = parseInt(quantityInput.value, 10);
                    if (isNaN(quantity) || quantity <= 0) {
                        alert('Please enter a valid quantity.');
                        return;
                    }

                    const totalPrice = selectedProduct.price * quantity;

                    const row = document.createElement('tr');
                    row.setAttribute('data-product-id', selectedProduct.id); // Ensure product ID is set as a data attribute
                    row.innerHTML = `
                        <td class="py-2 px-4">${selectedProduct.name}</td>
                        <td class="py-2 px-4">${formatPrice(selectedProduct.price)}</td>
                        <td class="py-2 px-4">${quantity}</td>
                        <td class="py-2 px-4">${formatPrice(totalPrice)}</td>
                        <td class="py-2 px-4">
                            <button class="remove-item-btn px-2 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                Remove
                            </button>
                        </td>
                    `;

                    // Add remove functionality
                    row.querySelector('.remove-item-btn').addEventListener('click', function () {
                        row.remove();
                        checkIfTableIsEmpty();
                        updateInvoiceSummary();
                    });

                    invoiceItemsTableBody.appendChild(row);

                    // Hide empty table message
                    emptyTableMessage.style.display = 'none';

                    // Reset product and quantity
                    selectedProduct = null;
                    productDetails.innerHTML = '<p>No product selected.</p>';
                    quantityInput.value = '';

                    // Revert "Change Product" button back to "Select Product"
                    selectProductBtn.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Select Product
                    `;

                    updateInvoiceSummary();
                });

                // Check if the table is empty and show the message
                function checkIfTableIsEmpty() {
                    if (invoiceItemsTableBody.children.length === 1) {
                        emptyTableMessage.style.display = 'table-row';
                    } else {
                        emptyTableMessage.style.display = 'none';
                    }
                }

                // Initial check for empty table
                checkIfTableIsEmpty();

                // Search functionality
                searchDriverInput.addEventListener('input', function () {
                    const query = this.value.trim();
                    fetchDrivers(query);
                });

                searchShopInput.addEventListener('input', function () {
                    const query = this.value.trim();
                    fetchShops(query);
                });

                searchProductInput.addEventListener('input', function () {
                    const query = this.value.trim();
                    fetchProducts(query);
                });

                const totalProductsElement = document.getElementById('total-products');
                const totalItemsElement = document.getElementById('total-items');
                const subtotalElement = document.getElementById('subtotal');

                // Update invoice summary
                function updateInvoiceSummary() {
                    const rows = Array.from(invoiceItemsTableBody.children).filter(row => row !== emptyTableMessage);
                    const totalProducts = rows.length;
                    const totalItems = rows.reduce((sum, row) => {
                        const quantity = parseInt(row.children[2].textContent, 10);
                        return sum + quantity;
                    }, 0);
                    const subtotal = rows.reduce((sum, row) => {
                        const totalPrice = parseFloat(row.children[3].textContent.replace('Rs ', ''));
                        return sum + totalPrice;
                    }, 0);

                    totalProductsElement.textContent = totalProducts;
                    totalItemsElement.textContent = totalItems;
                    subtotalElement.textContent = `Rs ${subtotal.toFixed(2)}`;
                }

                // Update summary after adding a product
                addProductBtn.addEventListener('click', function () {
                    // ...existing code...
                    updateInvoiceSummary();
                });

                // Update summary after removing a product
                invoiceItemsTableBody.addEventListener('click', function (event) {
                    if (event.target.classList.contains('remove-item-btn')) {
                        updateInvoiceSummary();
                    }
                });

                // Initial summary update
                updateInvoiceSummary();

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

                const createInvoiceForm = document.getElementById('create-invoice-form'); // Ensure this is defined
                const createInvoiceBtn = document.getElementById('create-invoice-btn');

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
                        link.download = 'invoice.pdf';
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

                createInvoiceBtn.addEventListener('click', function (event) {
                    event.preventDefault();

                    // Populate hidden inputs with summary data
                    document.getElementById('total_products_input').value = document.getElementById('total-products').textContent;
                    document.getElementById('total_items_input').value = document.getElementById('total-items').textContent;
                    document.getElementById('subtotal_input').value = document.getElementById('subtotal').textContent.replace('Rs ', '');
                    document.getElementById('total_price_input').value = document.getElementById('subtotal').textContent.replace('Rs ', '');

                    // Prepare items array
                    const items = Array.from(invoiceItemsTableBody.children)
                        .filter(row => row !== emptyTableMessage)
                        .map(row => ({
                            product_id: parseInt(row.getAttribute('data-product-id'), 10), // Ensure product_id is an integer
                            quantity: parseInt(row.children[2].textContent, 10),
                            price: parseFloat(row.children[1].textContent.replace('Rs ', '')),
                        }));

                    console.log('Prepared items:', items); // Debugging log

                    // Validate items array
                    if (items.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: 'Please add at least one product to the invoice.',
                            confirmButtonColor: '#d33',
                        });
                        return;
                    }

                    // Append items to the form data
                    const formData = new FormData(createInvoiceForm);
                    items.forEach((item, index) => {
                        formData.append(`items[${index}][product_id]`, item.product_id);
                        formData.append(`items[${index}][quantity]`, item.quantity);
                        formData.append(`items[${index}][price]`, item.price);
                    });

                    console.log('Form data:', Object.fromEntries(formData.entries())); // Debugging log

                    // Send AJAX request
                    fetch('{{ route('invoices.store') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: formData,
                    })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => {
                                    throw err;
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success && data.pdf_url) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Invoice created successfully!',
                                    confirmButtonColor: '#3085d6',
                                }).then(() => {
                                    showInvoicePdfModal(data.pdf_url); // Show the PDF modal
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error); // Log the error
                            if (error.errors) {
                                const errorMessages = Object.values(error.errors).flat().join('\n');
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    text: errorMessages,
                                    confirmButtonColor: '#d33',
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An unexpected error occurred. Please try again.',
                                    confirmButtonColor: '#d33',
                                });
                            }
                        });
                });

                // Update driver_id when a driver is selected
                document.getElementById('drivers-table-body').addEventListener('click', function (event) {
                    const row = event.target.closest('tr');
                    if (row && row.dataset.driver) {
                        const driver = JSON.parse(row.dataset.driver);
                        driverIdInput.value = driver.id; // Set driver_id
                        document.getElementById('driver-details').innerHTML = `
                            <p><strong>Name:</strong> ${driver.name}</p>
                            <p><strong>Email:</strong> ${driver.email}</p>
                            <p><strong>Phone:</strong> ${driver.phone || 'N/A'}</p>
                        `;
                        selectDriverBtn.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m0 0l3-3m-3 3l3 3" />
                            </svg>
                            Change Driver
                        `;
                        document.getElementById('select-driver-modal').classList.add('hidden');
                    }
                });

                // Update shop_id when a shop is selected
                document.getElementById('shops-table-body').addEventListener('click', function (event) {
                    const row = event.target.closest('tr');
                    if (row && row.dataset.shop) {
                        const shop = JSON.parse(row.dataset.shop);
                        shopIdInput.value = shop.id; // Set shop_id
                        document.getElementById('shop-details').innerHTML = `
                            <p><strong>Name:</strong> ${shop.name}</p>
                            <p><strong>Address:</strong> ${shop.address}</p>
                            <p><strong>Phone:</strong> ${shop.phone || 'N/A'}</p>
                        `;
                        selectShopBtn.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m0 0l3-3m-3 3l3 3" />
                            </svg>
                            Change Shop
                        `;
                        document.getElementById('select-shop-modal').classList.add('hidden');
                    }
                });

                // Ensure driver_id and shop_id are included in the form submission
                document.getElementById('create-invoice-btn').addEventListener('click', function (event) {
                    if (!driverIdInput.value || !shopIdInput.value) {
                        event.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: 'Please select both a driver and a shop before creating the invoice.',
                            confirmButtonColor: '#d33',
                        });
                    }
                });
            });
        </script>
    </body>
</x-app-layout>
