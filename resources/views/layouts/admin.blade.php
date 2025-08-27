<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kelas App Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
        }
        .nav-active {
            @apply bg-primary-50 text-primary-700;
        }
        .nav-active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background-color: #059669;
        }
        .sidebar-item {
            position: relative;
        }
        
        /* Fix untuk mobile */
        @media (max-width: 768px) {
            .mobile-menu-open {
                overflow: hidden;
            }
        }
        
        /* Ensure hamburger is clickable */
        #mobile-menu-btn {
            z-index: 60;
            cursor: pointer;
            touch-action: manipulation;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen bg-gray-50">
        
        <!-- Mobile Header -->
        <div class="md:hidden fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center">
                <!-- Mobile Menu Button - Perbaikan di sini -->
                <button id="mobile-menu-btn" class="text-gray-600 hover:text-gray-900 mr-3 p-2 rounded-lg hover:bg-gray-100 transition-colors" type="button">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center mr-2">
                        <i class="fas fa-graduation-cap text-white text-sm"></i>
                    </div>
                    <span class="font-semibold text-gray-900">Kelas App</span>
                </div>
            </div>
            
            <!-- User Info Mobile -->
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center">
                    <span class="text-white text-sm font-medium">{{ substr(auth('admin')->user()->name, 0, 1) }}</span>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-500 hover:text-red-600 transition-colors p-1">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-white shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0 md:shadow-none border-r border-gray-200">
            
            <!-- Desktop Header -->
            <div class="hidden md:block px-6 py-6 border-b border-gray-200">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center mr-3">
                        <i class="fas fa-graduation-cap text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-semibold text-gray-900">Kelas App</h1>
                        <p class="text-xs text-gray-500">Admin Panel</p>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Header -->
            <div class="md:hidden px-6 py-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center mr-3">
                            <i class="fas fa-graduation-cap text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">Kelas App</h1>
                            <p class="text-xs text-gray-500">Admin Panel</p>
                        </div>
                    </div>
                    <!-- Close Button - Perbaikan di sini -->
                    <button id="close-sidebar" class="text-gray-600 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-100 transition-colors" type="button">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="mt-6 px-3 pb-4 overflow-y-auto" style="height: calc(100vh - 120px);">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors mb-1 {{ request()->routeIs('admin.dashboard') ? 'nav-active' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3 w-5 text-center"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- Categories -->
                <a href="{{ route('admin.categories.index') }}" 
                   class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors mb-1 {{ request()->routeIs('admin.categories.*') ? 'nav-active' : '' }}">
                    <i class="fas fa-layer-group mr-3 w-5 text-center"></i>
                    <span class="font-medium">Categories</span>
                </a>

                <!-- Classes -->
                <a href="{{ route('admin.classes.index') }}" 
                   class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors mb-1 {{ request()->routeIs('admin.classes.*') ? 'nav-active' : '' }}">
                    <i class="fas fa-chalkboard-teacher mr-3 w-5 text-center"></i>
                    <span class="font-medium">Classes</span>
                </a>

                <!-- Registrations -->
                <a href="{{ route('admin.registrations.index') }}" 
                   class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors mb-1 {{ request()->routeIs('admin.registrations.*') ? 'nav-active' : '' }}">
                    <i class="fas fa-users mr-3 w-5 text-center"></i>
                    <span class="font-medium">Registrations</span>
                </a>

                <!-- Reports -->
                <a href="{{ route('admin.reports.index') }}" 
                   class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors mb-1 {{ request()->routeIs('admin.reports.*') ? 'nav-active' : '' }}">
                    <i class="fas fa-chart-bar mr-3 w-5 text-center"></i>
                    <span class="font-medium">Reports</span>
                </a>

                <!-- Settings -->
                <a href="{{ route('admin.settings.index') }}" 
                   class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg hover:bg-primary-50 hover:text-primary-700 transition-colors mb-1 {{ request()->routeIs('admin.settings.*') ? 'nav-active' : '' }}">
                    <i class="fas fa-cog mr-3 w-5 text-center"></i>
                    <span class="font-medium">Settings</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar overlay for mobile -->
        <div id="sidebar-overlay" class="fixed inset-0 z-30 bg-gray-600 bg-opacity-50 transition-opacity duration-300 opacity-0 pointer-events-none md:hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden md:ml-0">
            
            <!-- Desktop Header -->
            <header class="hidden md:block bg-white shadow-sm border-b border-gray-200">
                <div class="flex justify-between items-center px-4 sm:px-6 lg:px-8 py-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">@yield('page-title')</h2>
                        @hasSection('breadcrumb')
                            <nav class="text-sm text-gray-500 mt-1">
                                @yield('breadcrumb')
                            </nav>
                        @endif
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="text-gray-500 hover:text-gray-700 p-2 rounded-lg hover:bg-gray-100">
                            <i class="fas fa-bell"></i>
                        </button>
                        
                        <!-- User Menu -->
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium">{{ substr(auth('admin')->user()->name, 0, 1) }}</span>
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-sm font-medium text-gray-700">{{ auth('admin')->user()->name }}</p>
                                <p class="text-xs text-gray-500">Administrator</p>
                            </div>
                        </div>
                        
                        <!-- Logout -->
                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-500 hover:text-red-600 transition-colors p-2 rounded-lg hover:bg-gray-100" title="Logout">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-4">
                    <div class="bg-primary-50 border border-primary-200 rounded-lg p-4 flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-primary-600 mr-3"></i>
                            <p class="text-sm font-medium text-primary-800">{{ session('success') }}</p>
                        </div>
                        <button onclick="this.parentElement.parentElement.style.display='none'" class="text-primary-600 hover:text-primary-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-4">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-600 mr-3"></i>
                            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                        </div>
                        <button onclick="this.parentElement.parentElement.style.display='none'" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 mt-16 md:mt-0">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- JavaScript - DIPERBAIKI -->
    <script>
        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing mobile menu...'); // Debug log
            
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const closeSidebar = document.getElementById('close-sidebar');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            console.log('Elements found:', {
                mobileMenuBtn: !!mobileMenuBtn,
                closeSidebar: !!closeSidebar,
                sidebar: !!sidebar,
                overlay: !!overlay
            }); // Debug log

            function openSidebar() {
                console.log('Opening sidebar...'); // Debug log
                if (sidebar && overlay) {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('opacity-0', 'pointer-events-none');
                    document.body.classList.add('mobile-menu-open');
                }
            }

            function closeSidebarFn() {
                console.log('Closing sidebar...'); // Debug log
                if (sidebar && overlay) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('opacity-0', 'pointer-events-none');
                    document.body.classList.remove('mobile-menu-open');
                }
            }

            // Event listeners dengan error handling
            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Mobile menu button clicked!'); // Debug log
                    openSidebar();
                });
                
                // Tambah event listener untuk touch devices
                mobileMenuBtn.addEventListener('touchend', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Mobile menu button touched!'); // Debug log
                    openSidebar();
                });
            }

            if (closeSidebar) {
                closeSidebar.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Close button clicked!'); // Debug log
                    closeSidebarFn();
                });
            }

            if (overlay) {
                overlay.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Overlay clicked!'); // Debug log
                    closeSidebarFn();
                });
            }

            // Close sidebar when clicking on navigation links in mobile
            const navLinks = document.querySelectorAll('#sidebar a');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 768) {
                        setTimeout(closeSidebarFn, 100);
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) {
                    closeSidebarFn();
                }
            });

            // CSRF Token Setup
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                window.csrfToken = csrfToken.getAttribute('content');
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
