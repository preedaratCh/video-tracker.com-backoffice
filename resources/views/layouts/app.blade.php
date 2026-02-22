<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin Panel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('sweetalert::alert')

    @stack('styles')

    <style>
        /* Details/Summary styling */
        details[open] .details-chevron {
            transform: rotate(180deg);
        }

        summary::-webkit-details-marker {
            display: none;
        }

        summary {
            outline: none;
        }

        /* Smooth transition for details/summary */
        details {
            overflow: hidden;
        }

        details summary {
            transition: margin 400ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        details[open] summary {
            margin-bottom: 8px;
        }

        details>div {
            max-height: 0;
            overflow: hidden;
            transition: max-height 600ms cubic-bezier(0.25, 0.46, 0.45, 0.94),
                opacity 500ms cubic-bezier(0.25, 0.46, 0.45, 0.94),
                transform 600ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
            opacity: 0;
            transform: translateY(-10px);
        }

        details[open]>div {
            max-height: 300px;
            opacity: 1;
            transform: translateY(0);
        }

        .details-chevron {
            transition: transform 450ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
    </style>
</head>

<body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
    <div class="h-screen flex">
        <!-- Sidebar -->
        <div class="bg-white shadow-xl flex-shrink-0 border-r border-gray-200 flex flex-col h-full"
            style="width: 280px;">
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-cube text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold gradient-text">Admin Panel</h1>
                        <p class="text-xs text-gray-500">Management System</p>
                    </div>
                </div>
            </div>

            <nav class="mt-6 px-1 flex-1 overflow-y-auto">
                <div class="px-3 mb-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Main Menu</p>
                </div>

                <a href="{{ route('dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 h-5 mr-3"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                @can('manage_users')
                    <a href="{{ route('users.index') }}"
                        class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fas fa-users w-5 h-5 mr-3"></i>
                        <span class="font-medium">User</span>
                    </a>
                @endcan

                @can('manage_roles')
                    <a href="{{ route('roles.index') }}"
                        class="sidebar-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                        <i class="fas fa-user-shield w-5 h-5 mr-3"></i>
                        <span class="font-medium">Role And Permission</span>
                    </a>
                @endcan
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col" style="width: calc(100% - 280px);">
            <!-- Top Navigation -->
            <header class=" backdrop-blur-sm">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center space-x-4">
                        <h2 class="text-2xl font-bold text-gray-800 animate-fade-in">@yield('title', 'Dashboard')</h2>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button
                            class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-200 relative group">
                            <i class="fas fa-bell"></i>
                            <span
                                class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full animate-pulse-slow"></span>
                        </button>

                        <!-- User Menu -->
                        <div class="relative">
                            <button id="userMenuButton"
                                class="flex items-center space-x-3 p-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-all duration-200">
                                <div
                                    class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center shadow-md">
                                    <span
                                        class="text-white text-sm font-medium">{{ auth()->check() ? substr(auth()->user()->name, 0, 1) : '?' }}</span>
                                </div>
                                <span class="font-medium hidden md:block">{{ auth()->check() ? auth()->user()->name : 'Guest' }}</span>
                                <i class="fas fa-chevron-down text-xs transition-transform duration-200"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="userDropdown"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-2 hidden z-50 animate-fade-in">
                                <a href="#"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                    <i class="fas fa-user mr-2"></i>Profile
                                </a>
                                <a href="#"
                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                    <i class="fas fa-cog mr-2"></i>Settings
                                </a>
                                <hr class="my-2 border-gray-200">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 transition-colors duration-200">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 animate-fade-in h-screen overflow-y-scroll">
                @if (session('success'))
                    <div
                        class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg animate-fade-in">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2 text-green-500"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if (session('error') || request('upload_error'))
                    <div
                        class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg animate-fade-in">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2 text-red-500"></i>
                            {{ session('error') ?: urldecode(request('upload_error')) }}
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Enhanced user dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            const userButton = document.getElementById('userMenuButton');
            const dropdown = document.getElementById('userDropdown');
            const chevron = userButton?.querySelector('.fas.fa-chevron-down');

            if (userButton && dropdown) {
                userButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('hidden');
                    chevron?.classList.toggle('rotate-180');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(event) {
                    if (!userButton.contains(event.target) && !dropdown.contains(event.target)) {
                        dropdown.classList.add('hidden');
                        chevron?.classList.remove('rotate-180');
                    }
                });
            }

            // Add smooth scrolling
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add loading states to forms
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML =
                            '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
                    }
                });
            });
        });
    </script>

    <!-- Error and Success Toast Notifications -->
    @if (session('error') || request('upload_error'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '{{ session('error') ?: urldecode(request('upload_error')) }}',
            showConfirmButton: false,
            timer: 6000,
            timerProgressBar: true
        });

        // ลบ upload_error parameters จาก URL หลังจากแสดง error แล้ว
        @if (request('upload_error'))
        const url = new URL(window.location);
        url.searchParams.delete('upload_error');
        url.searchParams.delete('alert_type');
        window.history.replaceState({}, document.title, url.pathname + url.search);
        @endif
    </script>
    @endif

    @if (session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true
        });
    </script>
    @endif

    @stack('scripts')
</body>

</html>
