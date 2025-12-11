<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'HRMS Admin') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Chart.js for charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>

    <!-- SweetAlert2 for beautiful modals -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Alpine.js for dropdown functionality -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .sidebar-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .stat-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-card-blue {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card-green {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .stat-card-purple {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 sidebar-gradient shadow-xl">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center justify-center h-16 px-4 bg-black bg-opacity-20">
                    <h1 class="text-xl font-bold text-white">
                        <i class="fas fa-users mr-2"></i>HRMS Pro
                    </h1>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 mt-6 px-4">
                    <div class="space-y-2">
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors {{ request()->routeIs('dashboard') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-chart-line mr-3"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('employees.index') }}"
                            class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors {{ request()->routeIs('employees.*') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-users mr-3"></i>
                            Employees
                        </a>

                        <a href="{{ route('departments.index') }}"
                            class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors {{ request()->routeIs('departments.*') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-building mr-3"></i>
                            Departments
                        </a>

                        <a href="{{ route('payroll.index') }}"
                            class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors {{ request()->routeIs('payroll.*') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-dollar-sign mr-3"></i>
                            Payroll
                        </a>

                        <a href="/attendance"
                            class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors {{ request()->is('attendance*') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-calendar-check mr-3"></i>
                            Attendance
                        </a>

                        <a href="/leaves"
                            class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors {{ request()->is('leaves*') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-calendar-days mr-3"></i>
                            Leave Management
                        </a>

                        <a href="/notifications"
                            class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors {{ request()->is('notifications*') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-bell mr-3"></i>
                            Notifications
                        </a>

                        <a href="/settings"
                            class="flex items-center px-4 py-3 text-white rounded-lg hover:bg-white hover:bg-opacity-10 transition-colors {{ request()->is('settings*') ? 'bg-white bg-opacity-20' : '' }}">
                            <i class="fas fa-cog mr-3"></i>
                            Settings
                        </a>
                        </a>
                    </div>
                </nav>

                <!-- User Profile -->
                <div class="p-4 border-t border-white border-opacity-20">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-white">Admin User</p>
                            <p class="text-xs text-white text-opacity-70">System Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center py-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                        </div>

                        <div class="flex items-center space-x-4">
                            <!-- Notifications -->
                            <div class="relative">
                                <button class="p-2 text-gray-400 hover:text-gray-500 relative"
                                    onclick="window.location.href='/notifications'">
                                    <i class="fas fa-bell text-xl"></i>
                                    <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400"></span>
                                </button>
                            </div>

                            <!-- Search -->
                            <div class="relative">
                                <input type="text" placeholder="Search..."
                                    class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                            </div>

                            <!-- Profile Dropdown -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center space-x-3 text-gray-700 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 rounded-lg p-2">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-bold text-white">AD</span>
                                    </div>
                                    <div class="hidden sm:block text-left">
                                        <p class="text-sm font-medium text-gray-700">Admin User</p>
                                        <p class="text-xs text-gray-500">Administrator</p>
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-400 text-sm transition-transform"
                                        :class="{ 'rotate-180': open }"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="open" @click.away="open = false"
                                    x-transition:enter="transition ease-out duration-100"
                                    x-transition:enter-start="transform opacity-0 scale-95"
                                    x-transition:enter-end="transform opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="transform opacity-100 scale-100"
                                    x-transition:leave-end="transform opacity-0 scale-95"
                                    class="absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                                    <div class="py-1">
                                        <!-- Profile Header -->
                                        <div class="px-4 py-3 border-b border-gray-100">
                                            <div class="flex items-center">
                                                <div
                                                    class="w-10 h-10 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-full flex items-center justify-center">
                                                    <span class="text-sm font-bold text-white">AD</span>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-sm font-medium text-gray-900">Admin User</p>
                                                    <p class="text-xs text-gray-500">admin@hrms.com</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Menu Items -->
                                        <a href="/profile"
                                            class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            <i class="fas fa-user mr-3 text-gray-400"></i>
                                            My Profile
                                        </a>

                                        <a href="/settings"
                                            class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            <i class="fas fa-cog mr-3 text-gray-400"></i>
                                            Settings
                                        </a>

                                        <a href="/notifications"
                                            class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            <i class="fas fa-bell mr-3 text-gray-400"></i>
                                            Notifications
                                            <span
                                                class="ml-auto bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full">3</span>
                                        </a>

                                        <div class="border-t border-gray-100"></div>

                                        <a href="/help"
                                            class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            <i class="fas fa-question-circle mr-3 text-gray-400"></i>
                                            Help & Support
                                        </a>

                                        <button onclick="logout()"
                                            class="w-full flex items-center px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt mr-3 text-red-400"></i>
                                            Sign Out
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Logout Form (Hidden) -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        function logout() {
            Swal.fire({
                title: 'Sign Out?',
                text: 'Are you sure you want to sign out of your account?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Sign Out',
                cancelButtonText: 'Cancel',
                customClass: {
                    popup: 'rounded-lg',
                    title: 'text-gray-900 font-semibold',
                    content: 'text-gray-600',
                    confirmButton: 'rounded-lg px-4 py-2',
                    cancelButton: 'rounded-lg px-4 py-2'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    Swal.fire({
                        title: 'Signing Out...',
                        text: 'Please wait while we log you out.',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'rounded-lg'
                        },
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit logout form after short delay
                    setTimeout(() => {
                        document.getElementById('logout-form').submit();
                    }, 1000);
                }
            });
        }
    </script>

    @yield('scripts')
</body>

</html>
