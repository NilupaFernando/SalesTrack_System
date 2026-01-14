<x-app-layout>

    <body class="bg-gray-900 text-gray-200">
        <div class="flex flex-col lg:flex-row min-h-screen">
            <x-sidebar />

            <div class="flex-1 p-4 lg:p-8">
                {{-- Sidebar Open Button --}}
                <button id="open-sidebar"
                    class="mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors lg:hidden">
                    <i data-lucide="menu" class="h-4 w-4"></i>
                </button>

                {{-- Main Content Wrapper --}}
                <div id="main-content" class="transition-all">
                    <h2 class="text-2xl lg:text-3xl font-bold text-gray-200 mb-4">Product Management</h2>
                    <p class="text-gray-400 mb-8">Manage products in the system.</p>

                    <div class="flex flex-col lg:flex-row gap-4 mb-6">
                        <div class="flex-1">
                            <label for="search-bar" class="block text-sm font-medium text-gray-400">Search</label>
                            <input id="search-bar" type="text" placeholder="Search by name or description"
                                class="block w-full mt-1 bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm">
                        </div>
                        <div class="flex items-end">
                            <button id="add-product-btn"
                                class="h-[42px] px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors w-full lg:w-auto flex items-center">
                                <i data-lucide="plus-circle" class="me-2"></i>
                                <span>Add Product</span>
                            </button>
                        </div>
                    </div>

                    <div class="bg-gray-800 rounded-lg border border-gray-700 p-4 lg:p-6 overflow-x-auto relative">
                        <!-- Spinner -->
                        <div id="loading-spinner"
                            class="absolute inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 hidden">
                            <div class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12">
                            </div>
                        </div>

                        <!-- Products Table -->
                        <table class="w-full text-left text-gray-200">
                            <thead class="border-b border-gray-700">
                                <tr>
                                    <th class="py-2 px-2 lg:px-4">Name</th>
                                    <th class="py-2 px-2 lg:px-4">Description</th>
                                    <th class="py-2 px-2 lg:px-4">Price</th>
                                    <th class="py-2 px-2 lg:px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="products-table-body">
                                <!-- Table content dynamically loaded here -->
                                <tr class="border-b border-gray-700">
                                    <td colspan="4" class="text-center py-4">
                                        <div class="flex flex-col items-center">
                                            <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                            <p class="text-gray-400 mt-2">No products found.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Product Modal -->
        <div id="add-product-modal"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
                <h3 class="text-xl font-bold text-gray-200 mb-4">Add Product</h3>
                <form id="add-product-form">
                    <div class="mb-4">
                        <label for="product-name" class="block text-sm font-medium text-gray-400">Name</label>
                        <input id="product-name" name="name" type="text"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm"
                            required>
                    </div>
                    <div class="mb-4">
                        <label for="product-description"
                            class="block text-sm font-medium text-gray-400">Description</label>
                        <textarea id="product-description" name="description"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm"></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="product-price" class="block text-sm font-medium text-gray-400">Price</label>
                        <input id="product-price" name="price" type="number" step="0.01"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm"
                            required>
                    </div>
                    <div class="flex justify-end gap-4">
                        <button type="button" id="cancel-add-product"
                            class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Update Product Modal -->
        <div id="update-product-modal"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-gray-800 rounded-lg p-6 w-full max-w-md">
                <h3 class="text-xl font-bold text-gray-200 mb-4">Update Product</h3>
                <form id="update-product-form">
                    <input type="hidden" id="update-product-id" name="id">
                    <div class="mb-4">
                        <label for="update-product-name" class="block text-sm font-medium text-gray-400">Name</label>
                        <input id="update-product-name" name="name" type="text"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm"
                            required>
                    </div>
                    <div class="mb-4">
                        <label for="update-product-description"
                            class="block text-sm font-medium text-gray-400">Description</label>
                        <textarea id="update-product-description" name="description"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm"></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="update-product-price" class="block text-sm font-medium text-gray-400">Price</label>
                        <input id="update-product-price" name="price" type="number" step="0.01"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm"
                            required>
                    </div>
                    <div class="flex justify-end gap-4">
                        <button type="button" id="cancel-update-product"
                            class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Update</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            // Define the setActiveTab function globally
            function setActiveTab(tab) {
                // Update navigation active state
                document.querySelectorAll('.nav-item').forEach(item => {
                    item.classList.remove('bg-blue-900', 'text-blue-300');
                    item.classList.add('text-gray-300', 'hover:bg-gray-700');
                });

                const activeTab = document.querySelector(`[data-tab="${tab}"]`);
                if (activeTab) {
                    activeTab.classList.remove('text-gray-300', 'hover:bg-gray-700');
                    activeTab.classList.add('bg-blue-900', 'text-blue-300');
                } else {
                    console.warn(`No element found with data-tab="${tab}"`);
                }
            }

            // Ensure sidebarOpen is not redeclared
            if (typeof sidebarOpen === 'undefined') {
                var sidebarOpen = false; // Sidebar starts hidden
            }

            // Sidebar toggle functionality
            document.getElementById('sidebar-toggle').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                const openSidebarButton = document.getElementById('open-sidebar');
                const mainContent = document.getElementById('main-content');

                sidebarOpen = !sidebarOpen;

                if (sidebarOpen) {
                    sidebar.classList.remove('hidden');
                    openSidebarButton.classList.add('hidden');
                    mainContent.classList.add('hidden'); // Hide main content when sidebar is open
                    document.body.classList.add('overflow-hidden'); // Disable scrolling
                } else {
                    sidebar.classList.add('hidden');
                    openSidebarButton.classList.remove('hidden');
                    mainContent.classList.remove('hidden'); // Show main content when sidebar is closed
                    document.body.classList.remove('overflow-hidden'); // Enable scrolling
                }
            });

            // Open Sidebar Button functionality
            document.getElementById('open-sidebar').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                const openSidebarButton = document.getElementById('open-sidebar');
                const mainContent = document.getElementById('main-content');

                sidebar.classList.remove('hidden');
                openSidebarButton.classList.add('hidden');
                mainContent.classList.add('hidden'); // Hide main content when sidebar is open
                document.body.classList.add('overflow-hidden'); // Disable scrolling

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

            document.addEventListener('DOMContentLoaded', function() {

                const loadingSpinner = document.getElementById('loading-spinner'); // Ensure this is defined
                const productsTableBody = document.getElementById('products-table-body');
                const searchBar = document.getElementById('search-bar');

                // Activate the "Products" tab in the sidebar
                setActiveTab('products');

                const addProductBtn = document.getElementById('add-product-btn');
                const addProductModal = document.getElementById('add-product-modal');
                const cancelAddProduct = document.getElementById('cancel-add-product');
                const addProductForm = document.getElementById('add-product-form');

                // Open Add Product Modal
                addProductBtn.addEventListener('click', () => {
                    addProductModal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden'; // Disable scrolling
                });

                // Close Add Product Modal
                cancelAddProduct.addEventListener('click', () => {
                    addProductModal.classList.add('hidden');
                    document.body.style.overflow = ''; // Enable scrolling
                });

                // Handle Add Product Form Submission
                addProductForm.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const formData = new FormData(addProductForm);

                    try {
                        const response = await fetch('{{ route('admin.products.store') }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                            body: formData,
                        });

                        if (response.ok) {
                            Swal.fire('Success', 'Product added successfully!', 'success');
                            addProductModal.classList.add('hidden');
                            document.body.style.overflow = '';
                            addProductForm.reset(); // Reset the form fields
                            refreshProductTable(); // Refresh the product table
                        } else {
                            const errorData = await response.json();
                            Swal.fire('Error', errorData.message || 'Failed to add product.', 'error');
                        }
                    } catch (error) {
                        Swal.fire('Error', error.message, 'error');
                    }
                });

                const updateProductModal = document.getElementById('update-product-modal');
                const updateProductForm = document.getElementById('update-product-form');
                const updateProductId = document.getElementById('update-product-id');
                const updateProductName = document.getElementById('update-product-name');
                const updateProductDescription = document.getElementById('update-product-description');
                const updateProductPrice = document.getElementById('update-product-price');
                const cancelUpdateProduct = document.getElementById('cancel-update-product');

                // Open Update Modal
                document.querySelectorAll('.update-product-btn').forEach(button => {
                    button.addEventListener('click', () => {
                        const id = button.getAttribute('data-id');
                        const name = button.getAttribute('data-name');
                        const description = button.getAttribute('data-description');
                        const price = button.getAttribute('data-price');

                        updateProductId.value = id; // Ensure the ID is set here
                        updateProductName.value = name;
                        updateProductDescription.value = description;
                        updateProductPrice.value = price;

                        updateProductModal.classList.remove('hidden');
                        document.body.style.overflow = 'hidden';
                    });
                });

                // Close Update Modal
                cancelUpdateProduct.addEventListener('click', () => {
                    updateProductModal.classList.add('hidden');
                    document.body.style.overflow = '';
                });

                // Handle Update Form Submission
                updateProductForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const id = updateProductId.value.trim(); // Retrieve the ID from the hidden input
                    const formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('_method', 'PUT');
                    formData.append('name', updateProductName.value.trim());
                    formData.append('description', updateProductDescription.value.trim());
                    formData.append('price', updateProductPrice.value.trim());

                    try {
                        const response = await fetch(`/admin/products/${id}`, { // Use the correct ID here
                            method: 'POST', // Change to POST to bypass browser restrictions
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-HTTP-Method-Override': 'PUT', // Laravel will interpret this as a PUT request
                            },
                            body: formData,
                        });

                        if (response.ok) {
                            Swal.fire('Success', 'Product updated successfully!', 'success');
                            updateProductModal.classList.add('hidden');
                            document.body.style.overflow = '';
                            refreshProductTable();
                        } else {
                            const errorData = await response.json();
                            Swal.fire('Error', errorData.message || 'Failed to update product.', 'error');
                        }
                    } catch (error) {
                        Swal.fire('Error', error.message, 'error');
                    }
                });

                // Handle Delete Product
                document.querySelectorAll('.delete-product-btn').forEach(button => {
                    button.addEventListener('click', async () => {
                        const id = button.getAttribute('data-id');

                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'This action cannot be undone.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, delete it!',
                            cancelButtonText: 'Cancel',
                        }).then(async (result) => {
                            if (result.isConfirmed) {
                                try {
                                    const response = await fetch(
                                        `/admin/products/${id}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Accept': 'application/json',
                                            },
                                        });

                                    if (response.ok) {
                                        Swal.fire('Deleted!',
                                            'Product deleted successfully.',
                                            'success');
                                        refreshProductTable();
                                    } else {
                                        const errorData = await response.json();
                                        Swal.fire('Error', errorData.message ||
                                            'Failed to delete product.', 'error');
                                    }
                                } catch (error) {
                                    Swal.fire('Error', error.message, 'error');
                                }
                            }
                        });
                    });
                });

                // Refresh Product Table
                async function refreshProductTable() {
                    try {
                        const response = await fetch('{{ route('products.fetch') }}');
                        const products = await response.json();

                        productsTableBody.innerHTML = products.map(product => `
                            <tr class="border-b border-gray-700">
                                <td class="py-2 px-2 lg:px-4">${product.name}</td>
                                <td class="py-2 px-2 lg:px-4">${product.description}</td>
                                <td class="py-2 px-2 lg:px-4">$${parseFloat(product.price).toFixed(2)}</td>
                                <td class="py-2 px-2 lg:px-4 flex gap-2">
                                    <button class="p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors update-product-btn" data-id="${product.id}" data-name="${product.name}" data-description="${product.description}" data-price="${product.price}">
                                        Edit
                                    </button>
                                    <button class="p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors delete-product-btn" data-id="${product.id}">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        `).join('');

                        // Reattach event listeners for dynamically added buttons
                        document.querySelectorAll('.update-product-btn').forEach(button => {
                            button.addEventListener('click', () => {
                                const id = button.getAttribute('data-id');
                                const name = button.getAttribute('data-name');
                                const description = button.getAttribute('data-description');
                                const price = button.getAttribute('data-price');

                                updateProductId.value = id; // Ensure the ID is set here
                                updateProductName.value = name;
                                updateProductDescription.value = description;
                                updateProductPrice.value = price;

                                updateProductModal.classList.remove('hidden');
                                document.body.style.overflow = 'hidden';
                            });
                        });

                        document.querySelectorAll('.delete-product-btn').forEach(button => {
                            button.addEventListener('click', async () => {
                                const id = button.getAttribute('data-id');

                                Swal.fire({
                                    title: 'Are you sure?',
                                    text: 'This action cannot be undone.',
                                    icon: 'warning',
                                    showCancelButton: true,
                                    confirmButtonText: 'Yes, delete it!',
                                    cancelButtonText: 'Cancel',
                                }).then(async (result) => {
                                    if (result.isConfirmed) {
                                        try {
                                            const response = await fetch(
                                                `/admin/products/${id}`, {
                                                    method: 'DELETE',
                                                    headers: {
                                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                        'Accept': 'application/json',
                                                    },
                                                });

                                            if (response.ok) {
                                                Swal.fire('Deleted!',
                                                    'Product deleted successfully.',
                                                    'success');
                                                refreshProductTable();
                                            } else {
                                                const errorData = await response
                                                    .json();
                                                Swal.fire('Error', errorData
                                                    .message ||
                                                    'Failed to delete product.',
                                                    'error');
                                            }
                                        } catch (error) {
                                            Swal.fire('Error', error.message,
                                                'error');
                                        }
                                    }
                                });
                            });
                        });
                    } catch (error) {
                        Swal.fire('Error', 'Failed to refresh product table.', 'error');
                    }
                }

                // Function to fetch and update the product table
                async function fetchAndUpdateProductTable(searchQuery = '') {
                    // Show the spinner
                    loadingSpinner.classList.remove('hidden');

                    try {
                        const response = await fetch(
                            `{{ route('products.fetch') }}?search=${encodeURIComponent(searchQuery)}`);
                        const products = await response.json();

                        if (products.length === 0) {
                            productsTableBody.innerHTML = `
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <div class="flex flex-col items-center">
                                            <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                            <p class="text-gray-400 mt-2">No details found.</p>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        } else {
                            productsTableBody.innerHTML = products.map(product => `
                                <tr class="border-b border-gray-700">
                                    <td class="py-2 px-2 lg:px-4">${product.name}</td>
                                    <td class="py-2 px-2 lg:px-4">${product.description}</td>
                                    <td class="py-2 px-2 lg:px-4">$${parseFloat(product.price).toFixed(2)}</td>
                                    <td class="py-2 px-2 lg:px-4 flex gap-2">
                                        <button class="p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors update-product-btn" data-id="${product.id}" data-name="${product.name}" data-description="${product.description}" data-price="${product.price}">
                                            Edit
                                        </button>
                                        <button class="p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors delete-product-btn" data-id="${product.id}">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            `).join('');
                        }

                        // Reattach event listeners for dynamically added buttons
                        attachEventListeners();
                    } catch (error) {
                        console.error('Error fetching products:', error);
                    } finally {
                        // Hide the spinner
                        loadingSpinner.classList.add('hidden');
                    }
                }

                // Attach event listeners to dynamically added buttons
                function attachEventListeners() {
                    document.querySelectorAll('.update-product-btn').forEach(button => {
                        button.addEventListener('click', () => {
                            const id = button.getAttribute('data-id');
                            const name = button.getAttribute('data-name');
                            const description = button.getAttribute('data-description');
                            const price = button.getAttribute('data-price');

                            document.getElementById('update-product-id').value = id;
                            document.getElementById('update-product-name').value = name;
                            document.getElementById('update-product-description').value = description;
                            document.getElementById('update-product-price').value = price;

                            document.getElementById('update-product-modal').classList.remove('hidden');
                            document.body.style.overflow = 'hidden';
                        });
                    });

                    document.querySelectorAll('.delete-product-btn').forEach(button => {
                        button.addEventListener('click', async () => {
                            const id = button.getAttribute('data-id');

                            Swal.fire({
                                title: 'Are you sure?',
                                text: 'This action cannot be undone.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, delete it!',
                                cancelButtonText: 'Cancel',
                            }).then(async (result) => {
                                if (result.isConfirmed) {
                                    try {
                                        const response = await fetch(
                                            `/admin/products/${id}`, {
                                                method: 'DELETE',
                                                headers: {
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    'Accept': 'application/json',
                                                },
                                            });

                                        if (response.ok) {
                                            Swal.fire('Deleted!',
                                                'Product deleted successfully.',
                                                'success');
                                            fetchAndUpdateProductTable(searchBar
                                            .value); // Refresh the table
                                        } else {
                                            const errorData = await response.json();
                                            Swal.fire('Error', errorData.message ||
                                                'Failed to delete product.', 'error'
                                                );
                                        }
                                    } catch (error) {
                                        Swal.fire('Error', error.message, 'error');
                                    }
                                }
                            });
                        });
                    });
                }

                // Fetch and update the product table when typing in the search bar
                searchBar.addEventListener('input', () => {
                    fetchAndUpdateProductTable(searchBar.value);
                });

                // Initial fetch to populate the product table
                fetchAndUpdateProductTable();
            });
        </script>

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
    </body>
</x-app-layout>
