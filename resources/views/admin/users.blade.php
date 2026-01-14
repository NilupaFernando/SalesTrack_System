<x-app-layout>

    <body class="bg-gray-900 text-gray-200">
        <div class="flex flex-col lg:flex-row min-h-screen">
            <x-sidebar />
            <div class="flex-1 p-4 lg:p-8">
                <button id="open-sidebar"
                    class="mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors lg:hidden">
                    <i data-lucide="menu" class="h-4 w-4"></i>
                </button>
                {{-- Hero Section --}}
                <div class="relative rounded-xl overflow-hidden mb-8">
                    <div
                        class="absolute inset-0 animate-gradient bg-gradient-to-r from-blue-900 via-gray-800 to-blue-700 opacity-70">
                    </div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between p-8">
                        <div class="w-full md:w-auto flex flex-col items-start">
                            <h1 class="text-3xl md:text-4xl font-extrabold text-white drop-shadow-lg mb-4">
                                User Management
                            </h1>
                            <p class="text-gray-400">Manage user accounts and permissions.</p>
                        </div>
                        <div class="mt-6 md:mt-0 flex flex-col items-center">
                            <div
                                class="bg-gray-900 bg-opacity-80 rounded-xl px-8 py-6 shadow-xl flex flex-col items-center">
                                <span id="users-date" class="block text-lg text-blue-300 font-semibold mb-2"></span>
                                <span class="block text-lg text-gray-200 mb-1">Current Time</span>
                                <span id="users-clock" class="text-3xl font-mono font-bold text-blue-200"></span>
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
                    function updateUsersClock() {
                        const clock = document.getElementById('users-clock');
                        const date = document.getElementById('users-date');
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
                    setInterval(updateUsersClock, 1000);
                    document.addEventListener('DOMContentLoaded', updateUsersClock);
                </script>
                <div class="flex flex-col lg:flex-row gap-4 mb-6">
                    <div class="w-full lg:w-auto">
                        <label for="role-filter" class="block text-sm font-medium text-gray-400">Filter by Role</label>
                        <select id="role-filter"
                            class="block w-full mt-1 bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm">
                            <option value="">All Roles</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                    <div class="max-w-720 flex-1">
                        <label for="search-bar" class="block text-sm font-medium text-gray-400">Search</label>
                        <input id="search-bar" type="text" placeholder="Search by name or email"
                            class="block w-full mt-1 bg-gray-800 border-gray-700 text-gray-200 rounded-md shadow-sm">
                    </div>
                    <div class="flex items-end">
                        <button id="add-user-btn"
                            class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors mt-6 lg:mt-0">
                            <i data-lucide="user-plus" class="h-4 w-4"></i>
                            Add User
                        </button>

                    </div>
                </div>
                <div id="users-table-wrapper"
                    class="bg-gray-800 rounded-lg border border-gray-700 p-4 lg:p-6 overflow-x-auto relative">
                    <div id="loading-spinner"
                        class="absolute inset-0 flex items-center justify-center bg-gray-900 bg-opacity-75 hidden">
                        <div class="loader ease-linear rounded-full border-4 border-t-4 border-gray-200 h-12 w-12">
                        </div>
                    </div>
                    <table class="w-full text-left text-gray-200">
                        <thead class="border-b border-gray-700">
                            <tr>
                                <th class="py-2 px-2 lg:px-4 cursor-pointer" id="user-id-th">
                                    User ID
                                    <span id="user-id-sort-icon" class="inline-block ml-1 align-middle">
                                        {{-- Sort SVG, up/down based on sortAscending --}}
                                        <svg id="sort-svg-up" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            style="display: inline;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 15l7-7 7 7" />
                                        </svg>
                                        <svg id="sort-svg-down" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            style="display: none;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </span>
                                </th>
                                <th class="py-2 px-2 lg:px-4">Name</th>
                                <th class="py-2 px-2 lg:px-4">Email</th>
                                <th class="py-2 px-2 lg:px-4">Phone</th>
                                <th class="py-2 px-2 lg:px-4">Role</th>
                                <th class="py-2 px-2 lg:px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="users-table-body">
                            <tr class="border-b border-gray-700">
                                <td colspan="6" class="text-center py-4">
                                    <div class="flex flex-col items-center">
                                        <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                        <p class="text-gray-400 mt-2">No users found.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                {{-- Edit User Modal --}}
                <div id="edit-user-modal"
                    class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 transition-all duration-300 hidden">
                    <div class="bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-8 relative">
                        <h2 class="text-2xl font-extrabold text-blue-400 mb-6 flex items-center gap-2">
                            <i data-lucide="user" class="w-6 h-6 text-blue-400"></i>
                            Edit User
                        </h2>
                        <form id="edit-user-form" class="space-y-5">
                            @csrf
                            @method('PUT')
                            <input type="hidden" id="edit-user-id">
                            <div>
                                <label for="edit-user-name"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Name</label>
                                <input id="edit-user-name" type="text"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                            </div>
                            <div>
                                <label for="edit-user-email"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Email</label>
                                <input id="edit-user-email" type="email"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                            </div>
                            <div>
                                <label for="edit-user-phone"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Phone</label>
                                <input id="edit-user-phone" type="text"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                            </div>
                            <div>
                                <label for="edit-user-role"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Role</label>
                                <select id="edit-user-role"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    <option value="admin">Admin</option>
                                    <option value="user">User</option>
                                </select>
                            </div>
                            <div class="flex justify-end gap-2 mt-6">
                                <button type="button" id="cancel-edit-user"
                                    class="px-4 py-2 bg-gray-700 text-gray-200 rounded-lg hover:bg-gray-600 transition-colors font-semibold">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold shadow">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- Register User Modal --}}
                <div id="register-user-modal"
                    class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 transition-all duration-300 hidden">
                    <div
                        class="bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl w-full max-w-md p-8 relative">
                        <h2 class="text-2xl font-extrabold text-blue-400 mb-6 flex items-center gap-2">
                            <i data-lucide="user-plus" class="w-6 h-6 text-blue-400"></i>
                            Register User
                        </h2>
                        <form id="register-user-form" class="space-y-5">
                            <div>
                                <label for="modal-name"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Name</label>
                                <input id="modal-name"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                    type="text" name="name" required />
                            </div>
                            <div>
                                <label for="modal-email"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Email</label>
                                <input id="modal-email"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                    type="email" name="email" required />
                            </div>
                            <div>
                                <label for="modal-phone"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Phone</label>
                                <input id="modal-phone"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition"
                                    type="text" name="phone" />
                            </div>
                            <div>
                                <label for="modal-role"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Role</label>
                                <select id="modal-role" name="role"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition">
                                    <option value="user" selected>User</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="relative">
                                <label for="modal-password"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Password</label>
                                <input id="modal-password"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition pr-10"
                                    type="password" name="password" required />
                                <button type="button" id="toggle-password"
                                    class="absolute right-3 top-8 text-gray-400 hover:text-blue-400 focus:outline-none">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <div class="relative">
                                <label for="modal-password-confirmation"
                                    class="block text-sm font-semibold text-gray-300 mb-1">Confirm Password</label>
                                <input id="modal-password-confirmation"
                                    class="block w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-200 focus:ring-2 focus:ring-blue-600 transition pr-10"
                                    type="password" name="password_confirmation" required />
                                <button type="button" id="toggle-password-confirmation"
                                    class="absolute right-3 top-8 text-gray-400 hover:text-blue-400 focus:outline-none">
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
                        <button type="button" id="close-modal-btn-top"
                            class="absolute top-4 right-4 text-gray-400 hover:text-gray-200 transition">
                            <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>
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

            .overflow-hidden {
                overflow: hidden;
            }
        </style>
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
                const mainContent = document.getElementById('main-content');

                sidebarOpen = !sidebarOpen;

                if (sidebarOpen) {
                    sidebar.classList.remove('hidden');
                    openSidebarButton.classList.add('hidden');
                    if (mainContent) mainContent.classList.add('hidden'); // Add null check
                    document.body.classList.add('overflow-hidden');
                } else {
                    sidebar.classList.add('hidden');
                    openSidebarButton.classList.remove('hidden');
                    if (mainContent) mainContent.classList.remove('hidden'); // Add null check
                    document.body.classList.remove('overflow-hidden');
                }
            });

            // Open Sidebar Button functionality
            document.getElementById('open-sidebar').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                const openSidebarButton = document.getElementById('open-sidebar');
                const mainContent = document.getElementById('main-content');

                sidebar.classList.remove('hidden');
                openSidebarButton.classList.add('hidden');
                if (mainContent) mainContent.classList.add('hidden'); // Add null check
                document.body.classList.add('overflow-hidden');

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

            // Define the setActiveTab function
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
                }
            }

            // Call setActiveTab for the "users" tab on page load
            document.addEventListener('DOMContentLoaded', function() {
                setActiveTab('users');

                const roleFilter = document.getElementById('role-filter');
                const searchBar = document.getElementById('search-bar');
                const usersTableBody = document.getElementById('users-table-body');
                const loadingSpinner = document.getElementById('loading-spinner');

                // Function to attach event listeners to edit and delete buttons
                function attachButtonListeners() {
                    document.querySelectorAll('.edit-user-button').forEach(button => {
                        button.addEventListener('click', function() {
                            const user = JSON.parse(this.getAttribute('data-user'));
                            editUserId.value = user.id;
                            editUserName.value = user.name;
                            editUserEmail.value = user.email;
                            editUserPhone.value = user.phone;
                            editUserRole.value = user.role;
                            editUserModal.classList.remove('hidden');
                        });
                    });

                    document.querySelectorAll('.delete-user-button').forEach(button => {
                        button.addEventListener('click', function() {
                            const userId = this.getAttribute('data-user-id');
                            showSwal({
                                title: 'Are you sure?',
                                text: 'This action cannot be undone.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, delete it!',
                                cancelButtonText: 'Cancel',
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    fetch(`/admin/users/${userId}`, {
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
                                                    text: 'User has been deleted.',
                                                }).then(() => location.reload());
                                            } else {
                                                showSwal({
                                                    icon: 'error',
                                                    title: 'Error',
                                                    text: data.message ||
                                                        'Failed to delete user.',
                                                });
                                            }
                                        })
                                        .catch(error => {
                                            console.error('Error deleting user:', error);
                                            showSwal({
                                                icon: 'error',
                                                title: 'Error',
                                                text: 'An error occurred while deleting the user.',
                                            });
                                        });
                                }
                            });
                        });
                    });
                }

                // Function to fetch and update the table content
                function fetchAndUpdateTable() {
                    const role = roleFilter.value;
                    const searchQuery = searchBar.value.toLowerCase();

                    loadingSpinner.classList.remove('hidden');

                    fetch(`{{ route('admin.filterUsers') }}?role=${role}&search=${searchQuery}`)
                        .then(response => response.json())
                        .then(data => {
                            // Sort by user id
                            data.sort((a, b) => sortAscending ? a.id - b.id : b.id - a.id);

                            if (data.length === 0) {
                                usersTableBody.innerHTML = `
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="flex flex-col items-center">
                                                <i data-lucide="alert-circle" class="w-8 h-8 text-gray-500"></i>
                                                <p class="text-gray-400 mt-2">No users found.</p>
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            } else {
                                usersTableBody.innerHTML = data.map(user => `
                                    <tr class="border-b border-gray-700">
                                        <td class="py-2 px-2 lg:px-4">${user.id}</td>
                                        <td class="py-2 px-2 lg:px-4">${user.name}</td>
                                        <td class="py-2 px-2 lg:px-4">${user.email}</td>
                                        <td class="py-2 px-2 lg:px-4">${user.phone || 'N/A'}</td>
                                        <td class="py-2 px-2 lg:px-4">${user.role.charAt(0).toUpperCase() + user.role.slice(1)}</td>
                                        <td class="py-2 px-2 lg:px-4 flex gap-2">
                                            <button class="p-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors edit-user-button" data-user='${JSON.stringify(user)}' title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l6.536-6.536a2 2 0 112.828 2.828L11.828 15H9v-2z" />
                                                </svg>
                                            </button>
                                            <button class="p-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors delete-user-button" data-user-id="${user.id}" title="Delete">
                                                <!-- Bin SVG -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m2 0v14a2 2 0 01-2 2H8a2 2 0 01-2-2V6m5 4v6m4-6v6" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                `).join('');
                            }

                            attachButtonListeners();
                        })
                        .catch(error => console.error('Error filtering users:', error))
                        .finally(() => {
                            loadingSpinner.classList.add('hidden');
                        });
                }

                // Trigger search when dropdown changes
                roleFilter.addEventListener('change', fetchAndUpdateTable);

                // Trigger search when typing in the search bar
                searchBar.addEventListener('input', fetchAndUpdateTable);

                // Initial fetch to populate the table
                fetchAndUpdateTable();

                const editUserModal = document.getElementById('edit-user-modal');
                const editUserForm = document.getElementById('edit-user-form');
                const editUserId = document.getElementById('edit-user-id');
                const editUserName = document.getElementById('edit-user-name');
                const editUserEmail = document.getElementById('edit-user-email');
                const editUserRole = document.getElementById('edit-user-role');
                const cancelEditUser = document.getElementById('cancel-edit-user');
                const editUserPhone = document.getElementById('edit-user-phone');

                // Open edit modal and populate user details
                document.querySelectorAll('.edit-user-button').forEach(button => {
                    button.addEventListener('click', function() {
                        const user = JSON.parse(this.getAttribute('data-user'));
                        editUserId.value = user.id;
                        editUserName.value = user.name;
                        editUserEmail.value = user.email;
                        editUserPhone.value = user.phone;
                        editUserRole.value = user.role;
                        editUserModal.classList.remove('hidden');
                    });
                });

                // Close edit modal
                cancelEditUser.addEventListener('click', function() {
                    editUserModal.classList.add('hidden');
                });

                // Handle form submission for updating user details
                editUserForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const userId = editUserId.value;

                    // Ensure all required fields are included in the FormData
                    const formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('_method', 'PUT');
                    formData.append('name', editUserName.value.trim());
                    formData.append('email', editUserEmail.value.trim());
                    formData.append('phone', editUserPhone.value.trim());
                    formData.append('role', editUserRole.value);

                    console.log('Updating user with ID:', userId);
                    console.log('Form data:', Object.fromEntries(formData.entries()));

                    fetch(`/admin/users/${userId}`, {
                            method: 'POST', // Change to POST to bypass browser restrictions
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-HTTP-Method-Override': 'PUT', // Laravel will interpret this as a PUT request
                            },
                            body: formData,
                        })
                        .then(response => {
                            console.log('Server response status:', response.status);
                            const contentType = response.headers.get('content-type');
                            if (contentType && contentType.includes('application/json')) {
                                return response.json();
                            } else {
                                throw new Error('Unexpected response format. Expected JSON.');
                            }
                        })
                        .then(data => {
                            console.log('Server response data:', data);
                            if (data.success) {
                                // Close the edit popup
                                editUserModal.classList.add('hidden');
                                showSwal({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'User updated successfully.',
                                }).then(() => location.reload());
                            } else if (data.errors) {
                                // Display validation errors
                                console.error('Validation errors:', data.errors);
                                let errorMessages = '';
                                for (const [field, messages] of Object.entries(data.errors)) {
                                    errorMessages += `${field}: ${messages.join(', ')}\n`;
                                }
                                showSwal({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    text: errorMessages,
                                });
                            } else {
                                showSwal({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message || 'Failed to update user.',
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error updating user:', error);
                            showSwal({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred while updating the user.',
                            });
                        });
                });

                const addUserBtn = document.getElementById('add-user-btn');
                const registerUserModal = document.getElementById('register-user-modal');
                const closeModalBtn = document.getElementById('close-modal-btn');
                const closeModalBtnTop = document.getElementById('close-modal-btn-top');
                const registerUserForm = document.getElementById('register-user-form');

                // Show modal and disable scrolling
                addUserBtn.addEventListener('click', function() {
                    registerUserModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                });
                closeModalBtn.addEventListener('click', function() {
                    registerUserModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                });
                closeModalBtnTop.addEventListener('click', function() {
                    registerUserModal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                });

                // Form submission logic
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
                                showSwal({
                                    icon: 'success',
                                    title: 'User Registered',
                                    text: 'User registered successfully!',
                                });
                                registerUserModal.classList.add('hidden');
                                document.body.classList.remove('overflow-hidden');
                                registerUserForm.reset();
                                document.getElementById('toggle-password').innerHTML =
                                    '<i data-lucide="eye" class="w-5 h-5"></i>';
                                document.getElementById('toggle-password-confirmation').innerHTML =
                                    '<i data-lucide="eye" class="w-5 h-5"></i>';
                                location.reload();
                            } else {
                                showSwal({
                                    icon: 'error',
                                    title: 'Registration Failed',
                                    text: data.message,
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showSwal({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred while registering the user.',
                            });
                        });
                });

                // Eye icon toggle for password fields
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

                // Define showSwal globally before any usage, and always return the Swal.fire Promise
                window.showSwal = function(options) {
                    return Swal.fire(Object.assign({
                        background: '#22223b',
                        color: '#e2e8f0',
                        confirmButtonColor: '#2563eb',
                        cancelButtonColor: '#4b5563'
                    }, options));
                };

                let sortAscending = true;

                function updateSortIcon() {
                    document.getElementById('sort-svg-up').style.display = sortAscending ? 'inline' : 'none';
                    document.getElementById('sort-svg-down').style.display = sortAscending ? 'none' : 'inline';
                }

                // Add sorting functionality for User ID column
                document.getElementById('user-id-th').addEventListener('click', function() {
                    sortAscending = !sortAscending;
                    updateSortIcon();
                    fetchAndUpdateTable();
                });

                // Call on load to set correct icon
                document.addEventListener('DOMContentLoaded', updateSortIcon);
            });
        </script>
    </body>
</x-app-layout>
