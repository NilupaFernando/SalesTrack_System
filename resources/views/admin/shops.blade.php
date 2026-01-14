{{-- filepath: /F:/RedCode Projects/RC-SalesTrackSystem/resources/views/admin/shops.blade.php --}}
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

                {{-- Hero Section (similar to invoices.blade.php) --}}
                <div class="relative rounded-xl overflow-hidden mb-8">
                    <div class="absolute inset-0 animate-gradient bg-gradient-to-r from-blue-900 via-gray-800 to-blue-700 opacity-70"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between p-8">
                        <div class="w-full md:w-auto flex flex-col items-start">
                            <h1 class="text-3xl md:text-4xl font-extrabold text-white drop-shadow-lg mb-4">
                                Shop Management
                            </h1>
                            <p class="text-gray-400">Manage shop details and notifications.</p>
                        </div>
                        <div class="mt-6 md:mt-0 flex flex-col items-center">
                            <div class="bg-gray-900 bg-opacity-80 rounded-xl px-8 py-6 shadow-xl flex flex-col items-center">
                                <span id="shops-date" class="block text-lg text-blue-300 font-semibold mb-2"></span>
                                <span class="block text-lg text-gray-200 mb-1">Current Time</span>
                                <span id="shops-clock" class="text-3xl font-mono font-bold text-blue-200"></span>
                            </div>
                        </div>
                    </div>
                </div>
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
                </style>
                <script>
                    function updateShopsClock() {
                        const clock = document.getElementById('shops-clock');
                        const date = document.getElementById('shops-date');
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
                    setInterval(updateShopsClock, 1000);
                    document.addEventListener('DOMContentLoaded', updateShopsClock);
                </script>

                {{-- Main Content Wrapper --}}
                <div id="main-content" class="transition-all">

                    {{-- Filter Area --}}
                    <div class="flex flex-col lg:flex-row gap-4 mb-6">
                        {{-- Search Bar --}}
                        <div class="flex-1">
                            <label for="shop-search-bar" class="block text-sm font-medium text-gray-400">Search</label>
                            <input id="shop-search-bar" type="text" placeholder="Search by name or address"
                                class="block w-full mt-1 bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm">
                        </div>

                        {{-- Add Shop Button --}}
                        <div class="flex items-end">
                            <button id="add-shop-btn"
                                class="h-[42px] px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors w-full lg:w-auto flex items-center">
                                <i data-lucide="plus-circle" class="me-2"></i>
                                <span>Add Shop</span>
                            </button>
                        </div>
                    </div>

                    {{-- Shops Table --}}
                    <div id="shops-table-wrapper" class="bg-gray-800 rounded-lg border border-gray-700 p-4 lg:p-6 overflow-x-auto relative">
                        {{-- Spinner --}}
                        <div id="shop-loading-spinner"
                            class="absolute inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 hidden">
                            <div class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12">
                            </div>
                        </div>

                        {{-- Shops Table --}}
                        <table class="w-full text-left text-gray-200">
                            <thead class="border-b border-gray-700">
                                <tr>
                                    <th class="py-2 px-2 lg:px-4 cursor-pointer" id="shop-id-th">
                                        Shop ID
                                        <span id="shop-id-sort-icon" class="inline-block ml-1 align-middle">
                                            <svg id="shop-sort-svg-up" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                style="display: inline;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 15l7-7 7 7" />
                                            </svg>
                                            <svg id="shop-sort-svg-down" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                style="display: none;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </span>
                                    </th>
                                    <th class="py-2 px-2 lg:px-4">Name</th>
                                    <th class="py-2 px-2 lg:px-4">Address</th>
                                    <th class="py-2 px-2 lg:px-4">Phone</th>
                                    <th class="py-2 px-2 lg:px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="shops-table-body">
                                {{-- Table content dynamically loaded here --}}
                                <tr class="border-b border-gray-700">
                                    <td colspan="6" class="text-center py-4">
                                        <div class="flex flex-col items-center">
                                            <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                            <p class="text-gray-400 mt-2">No shops found.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        {{-- Pagination Controls --}}
                        <div id="shops-pagination-controls" class="flex justify-end items-center mt-4 gap-2"></div>
                        {{-- Total Shops Count --}}
                        <div id="total-shops-count" class="absolute left-4 bottom-4 text-gray-400 text-sm"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Add/Edit Shop Modal --}}
        <div id="shop-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 transition-all duration-300 hidden overflow-y-auto">
            <div class="bg-gray-800 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-8 relative">
                <div class="flex justify-between items-center mb-6">
                    <h2 id="shop-modal-title" class="text-2xl font-extrabold text-blue-400 flex items-center gap-2">
                        <i data-lucide="store" class="w-6 h-6 text-blue-400"></i>
                        Add Shop
                    </h2>
                    <button type="button" id="cancel-shop-modal" class="text-gray-400 hover:text-gray-200 absolute top-8 right-8">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                <form id="shop-form">
                    @csrf
                    <input type="hidden" id="shop-id" name="id">
                    <div class="mb-4">
                        <label for="shop-name" class="block text-sm font-medium text-gray-400">Name</label>
                        <input id="shop-name" type="text"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            required>
                    </div>
                    <div class="mb-4">
                        <label for="shop-address" class="block text-sm font-medium text-gray-400">Address</label>
                        <input id="shop-address" type="text"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            required>
                    </div>
                    <div class="mb-4">
                        <label for="shop-phone" class="block text-sm font-medium text-gray-400">Phone</label>
                        <input id="shop-phone" type="text"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="mb-4">
                        <label for="shop-notification-method"
                            class="block text-sm font-medium text-gray-400">Notification Method</label>
                        <select id="shop-notification-method"
                            class="block w-full mt-1 bg-gray-700 border-gray-600 text-gray-200 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                            required>
                            <option value="sms">SMS</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label for="shop-notification-value"
                            class="block text-sm font-medium text-gray-400">Notification Value</label>
                        <input id="shop-notification-value" type="text"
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

        {{-- Shop Details Modal --}}
        <div id="view-shop-modal"
            class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 transition-all duration-300 hidden overflow-y-auto">
            <div class="bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-8 relative">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-extrabold text-blue-400 flex items-center gap-2">
                        <i data-lucide="store" class="w-6 h-6 text-blue-400"></i>
                        Shop Details
                    </h3>
                    <button id="close-view-shop-modal" class="text-gray-400 hover:text-gray-200 absolute top-8 right-8">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                <div id="shop-details-content" class="text-gray-200">
                    <div class="mb-4">
                        <span class="block text-lg font-bold text-blue-300 mb-2">Shop ID: <span id="shop-details-id"></span></span>
                        <span class="block text-lg font-bold text-blue-300 mb-2">Name: <span id="shop-details-name"></span></span>
                    </div>
                    <div class="mb-2">
                        <span class="block text-gray-400">Address:</span>
                        <span id="shop-details-address" class="block text-gray-200"></span>
                    </div>
                    <div class="mb-2">
                        <span class="block text-gray-400">Phone:</span>
                        <span id="shop-details-phone" class="block text-gray-200"></span>
                    </div>
                    <div class="mb-2">
                        <span class="block text-gray-400">Notification Method:</span>
                        <span id="shop-details-notification-method" class="block text-gray-200"></span>
                    </div>
                    <div class="mb-2">
                        <span class="block text-gray-400">Notification Value:</span>
                        <span id="shop-details-notification-value" class="block text-gray-200"></span>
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

            // Ensure sidebarOpen is not redeclared
            if (typeof sidebarOpen === 'undefined') {
                var sidebarOpen = false; // Sidebar starts hidden
            }

            // Sidebar toggle functionality
            const sidebarToggle = document.getElementById('sidebar-toggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    const sidebar = document.getElementById('sidebar');
                    const openSidebarButton = document.getElementById('open-sidebar');
                    const mainContent = document.getElementById('main-content');
                    const shopsTableWrapper = document.getElementById('shops-table-wrapper');

                    sidebarOpen = !sidebarOpen;

                    if (sidebarOpen) {
                        sidebar.classList.remove('hidden');
                        openSidebarButton?.classList.add('hidden'); // Add null check
                        mainContent?.classList.add('hidden'); // Add null check
                        shopsTableWrapper?.classList.add('hidden'); // Hide shops table
                        document.body.classList.add('overflow-hidden'); // Disable scrolling
                    } else {
                        sidebar.classList.add('hidden');
                        openSidebarButton?.classList.remove('hidden'); // Add null check
                        mainContent?.classList.remove('hidden'); // Add null check
                        shopsTableWrapper?.classList.remove('hidden'); // Show shops table
                        document.body.classList.remove('overflow-hidden'); // Enable scrolling
                    }
                });
            }

            // Open Sidebar Button functionality
            const openSidebarButton = document.getElementById('open-sidebar');
            if (openSidebarButton) {
                openSidebarButton.addEventListener('click', function() {
                    const sidebar = document.getElementById('sidebar');
                    const mainContent = document.getElementById('main-content');
                    const shopsTableWrapper = document.getElementById('shops-table-wrapper');

                    sidebar.classList.remove('hidden');
                    openSidebarButton.classList.add('hidden');
                    mainContent?.classList.add('hidden'); // Add null check
                    shopsTableWrapper?.classList.add('hidden'); // Hide shops table
                    document.body.classList.add('overflow-hidden'); // Disable scrolling

                    sidebarOpen = true;
                });
            }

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
                const shopSearchBar = document.getElementById('shop-search-bar');
                const shopsTableBody = document.getElementById('shops-table-body');
                const shopLoadingSpinner = document.getElementById('shop-loading-spinner');
                const shopsPaginationControls = document.getElementById('shops-pagination-controls');
                const totalShopsCount = document.getElementById('total-shops-count');
                const shopModal = document.getElementById('shop-modal');
                const shopForm = document.getElementById('shop-form');
                const shopId = document.getElementById('shop-id');
                const shopName = document.getElementById('shop-name');
                const shopAddress = document.getElementById('shop-address');
                const shopPhone = document.getElementById('shop-phone');
                const shopNotificationMethod = document.getElementById('shop-notification-method');
                const shopNotificationValue = document.getElementById('shop-notification-value');
                const cancelShopModal = document.getElementById('cancel-shop-modal');
                const addShopBtn = document.getElementById('add-shop-btn');
                const shopModalTitle = document.getElementById('shop-modal-title');

                // Attach event listeners to shop action buttons
                function attachShopButtonListeners() {
                    // Edit button functionality
                    document.querySelectorAll('.edit-shop-button').forEach(button => {
                        button.addEventListener('click', function() {
                            const shop = JSON.parse(this.getAttribute('data-shop'));
                            shopId.value = shop.id;
                            shopName.value = shop.name;
                            shopAddress.value = shop.address;
                            shopPhone.value = shop.phone || '';
                            shopNotificationMethod.value = shop.notification_method;
                            shopNotificationValue.value = shop.notification_value;
                            shopModal.classList.remove('hidden');
                            shopModalTitle.textContent = 'Edit Shop';
                            document.body.classList.add('overflow-hidden'); // Disable scrolling
                        });
                    });

                    // Delete button functionality
                    document.querySelectorAll('.delete-shop-button').forEach(button => {
                        button.addEventListener('click', function() {
                            const shopId = this.getAttribute('data-shop-id');
                            showSwal({
                                title: 'Are you sure?',
                                text: 'This action cannot be undone.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, delete it!',
                                cancelButtonText: 'Cancel',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    fetch(`/admin/shops/${shopId}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            },
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                showSwal({
                                                    icon: 'success',
                                                    title: 'Deleted!',
                                                    text: 'Shop has been deleted.',
                                                }).then(() => location.reload());
                                            } else {
                                                showSwal({
                                                    icon: 'error',
                                                    title: 'Error',
                                                    text: data.message || 'Failed to delete shop.',
                                                });
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error deleting shop:', error);
                                            showSwal({
                                                icon: 'error',
                                                title: 'Error',
                                                text: 'An error occurred while deleting the shop.',
                                            });
                                        });
                                }
                            });
                        });
                    });

                    // View button functionality
                    document.querySelectorAll('.view-shop-button').forEach(button => {
                        button.addEventListener('click', function() {
                            const shop = JSON.parse(this.getAttribute('data-shop'));
                            document.getElementById('shop-details-id').textContent = shop.id;
                            document.getElementById('shop-details-name').textContent = shop.name;
                            document.getElementById('shop-details-address').textContent = shop.address;
                            document.getElementById('shop-details-phone').textContent = shop.phone || 'N/A';
                            document.getElementById('shop-details-notification-method').textContent = shop.notification_method || 'N/A';
                            document.getElementById('shop-details-notification-value').textContent = shop.notification_value || 'N/A';
                            document.getElementById('view-shop-modal').classList.remove('hidden');
                            document.body.classList.add('overflow-hidden');
                        });
                    });

                    // Fix: Attach close event for shop view modal here
                    const closeViewShopModalBtn = document.getElementById('close-view-shop-modal');
                    if (closeViewShopModalBtn) {
                        closeViewShopModalBtn.onclick = function() {
                            document.getElementById('view-shop-modal').classList.add('hidden');
                            document.body.classList.remove('overflow-hidden');
                        };
                    }
                }

                let allShops = [];
                let currentShopPage = 1;
                const shopPageSize = 10;
                let shopSortAscending = true;

                function updateShopSortIcon() {
                    document.getElementById('shop-sort-svg-up').style.display = shopSortAscending ? 'inline' : 'none';
                    document.getElementById('shop-sort-svg-down').style.display = shopSortAscending ? 'none' : 'inline';
                }

                document.getElementById('shop-id-th').addEventListener('click', function() {
                    shopSortAscending = !shopSortAscending;
                    updateShopSortIcon();
                    renderShopsTable();
                });

                document.addEventListener('DOMContentLoaded', updateShopSortIcon);

                function renderShopsTable() {
                    // Sort shops by id
                    let shops = [...allShops];
                    shops.sort((a, b) => shopSortAscending ? a.id - b.id : b.id - a.id);

                    const startIdx = (currentShopPage - 1) * shopPageSize;
                    const endIdx = startIdx + shopPageSize;
                    const pageShops = shops.slice(startIdx, endIdx);

                    shopsTableBody.innerHTML = pageShops.length ?
                        pageShops.map(shop => `
                            <tr class="border-b border-gray-700">
                                <td class="py-2 px-2 lg:px-4">${shop.id}</td>
                                <td class="py-2 px-2 lg:px-4">${shop.name}</td>
                                <td class="py-2 px-2 lg:px-4">${shop.address}</td>
                                <td class="py-2 px-2 lg:px-4">${shop.phone || 'N/A'}</td>
                                <td class="py-2 px-2 lg:px-4 flex gap-2">
                                    <button class="view-shop-button p-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                                        data-shop='${JSON.stringify(shop)}' title="View">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button class="edit-shop-button p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                                        data-shop='${JSON.stringify(shop)}' title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536M9 13l6.536-6.536a2 2 0 112.828 2.828L11.828 15H9v-2z" />
                                        </svg>
                                    </button>
                                    <button class="delete-shop-button p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                                        data-shop-id="${shop.id}" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m2 0v14a2 2 0 01-2 2H8a2 2 0 01-2-2V6m5 4v6m4-6v6" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        `).join('') :
                        `<tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="flex flex-col items-center">
                                    <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                    <p class="text-gray-400 mt-2">No shops found.</p>
                                </div>
                            </td>
                        </tr>`;

                    renderShopsPagination();
                    totalShopsCount.textContent = `Total shops: ${allShops.length}`;
                    attachShopButtonListeners();
                }

                function renderShopsPagination() {
                    const totalPages = Math.ceil(allShops.length / shopPageSize);
                    shopsPaginationControls.innerHTML = '';

                    if (totalPages <= 1) return;

                    // Previous Button
                    const prevBtn = document.createElement('button');
                    prevBtn.textContent = 'Previous';
                    prevBtn.className = 'px-3 py-1 bg-gray-700 text-white rounded hover:bg-gray-600';
                    prevBtn.disabled = currentShopPage === 1;
                    prevBtn.onclick = () => { currentShopPage--; renderShopsTable(); };
                    shopsPaginationControls.appendChild(prevBtn);

                    // Page Info
                    const pageInfo = document.createElement('span');
                    pageInfo.textContent = `Page ${currentShopPage} of ${totalPages}`;
                    pageInfo.className = 'px-3 py-1 text-gray-400';
                    shopsPaginationControls.appendChild(pageInfo);

                    // Next Button
                    const nextBtn = document.createElement('button');
                    nextBtn.textContent = 'Next';
                    nextBtn.className = 'px-3 py-1 bg-gray-700 text-white rounded hover:bg-gray-600';
                    nextBtn.disabled = currentShopPage === totalPages;
                    nextBtn.onclick = () => { currentShopPage++; renderShopsTable(); };
                    shopsPaginationControls.appendChild(nextBtn);

                    // Last Button
                    const lastBtn = document.createElement('button');
                    lastBtn.textContent = 'Last';
                    lastBtn.className = 'px-3 py-1 bg-gray-700 text-white rounded hover:bg-gray-600';
                    lastBtn.disabled = currentShopPage === totalPages;
                    lastBtn.onclick = () => { currentShopPage = totalPages; renderShopsTable(); };
                    shopsPaginationControls.appendChild(lastBtn);
                }

                // Replace fetchAndUpdateShops to use pagination
                function fetchAndUpdateShops() {
                    const searchQuery = shopSearchBar.value.toLowerCase();

                    shopLoadingSpinner.classList.remove('hidden');

                    fetch(`{{ route('shops.fetch') }}?search=${searchQuery}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            allShops = data || [];
                            currentShopPage = 1;
                            renderShopsTable();
                        })
                        .catch(error => {
                            allShops = [];
                            renderShopsTable();
                            console.error('Error fetching shops:', error);
                        })
                        .finally(() => shopLoadingSpinner.classList.add('hidden'));
                }

                // Open modal for adding a new shop
                addShopBtn.addEventListener('click', function() {
                    shopForm.reset();
                    shopId.value = '';
                    shopModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden'); // Disable scrolling
                });

                // Close modal
                cancelShopModal.addEventListener('click', function() {
                    shopModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden'); // Enable scrolling
                });

                // Handle form submission for adding/updating shops
                shopForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const method = shopId.value ? 'PUT' : 'POST';
                    const url = shopId.value ? `/admin/shops/${shopId.value}` : `{{ route('shops.store') }}`;

                    const formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    if (shopId.value) {
                        formData.append('_method', 'PUT');
                    }
                    formData.append('name', shopName.value.trim());
                    formData.append('address', shopAddress.value.trim());
                    formData.append('phone', shopPhone.value.trim());
                    formData.append('notification_method', shopNotificationMethod.value);
                    formData.append('notification_value', shopNotificationValue.value.trim());

                    fetch(url, {
                            method: 'POST', // Use POST with _method override for PUT
                            headers: {
                                'Accept': 'application/json',
                            },
                            body: formData,
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(data => {
                                    throw {
                                        status: response.status,
                                        data
                                    };
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                showSwal({
                                    icon: 'success',
                                    title: shopId.value ? 'Shop Updated' : 'Shop Added',
                                    text: `The shop has been ${shopId.value ? 'updated' : 'added'} successfully!`,
                                }).then(() => {
                                    shopModal.classList.add('hidden');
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
                                showSwal({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    text: errorMessages,
                                });
                            } else {
                                console.error('Error adding/updating shop:', error);
                                showSwal({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An error occurred while processing the shop.',
                                });
                            }
                        });
                });

                // Initial fetch to populate the table
                fetchAndUpdateShops();

                // Trigger search when typing in the search bar
                shopSearchBar.addEventListener('input', fetchAndUpdateShops);

                // Ensure the body doesn't scroll when overflow-hidden is applied
                const style = document.createElement('style');
                style.innerHTML = `
                    .overflow-hidden {
                        overflow: hidden;
                    }
                `;
                document.head.appendChild(style);
            });
        </script>
    </body>
</x-app-layout>
