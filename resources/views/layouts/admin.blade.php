@extends('layouts.app')

@section('content')
<div class="h-screen flex overflow-hidden bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors duration-300"
     x-data="{ 
         mobileSidebarOpen: false,
         sidebarCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
         toggleSidebar() {
             this.sidebarCollapsed = !this.sidebarCollapsed;
             localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
         }
     }"
>
    <!-- MOBILE SIDEBAR DRAWER (Alpine.js controlled) -->
    <div x-show="mobileSidebarOpen" class="md:hidden fixed inset-0 z-40 flex" x-cloak>
        <!-- Overlay -->
        <div @click="mobileSidebarOpen = false" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-650/80 backdrop-blur-sm"></div>

        <!-- Sidebar container -->
        <div x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative flex-1 flex flex-col max-w-xs w-full bg-white dark:bg-slate-900 border-r border-slate-250 dark:border-slate-850">
            
            <div class="absolute top-0 right-0 -mr-12 pt-2">
                <button @click="mobileSidebarOpen = false" class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center px-6 py-5 border-b border-slate-100 dark:border-slate-850 space-x-2">
                <svg class="h-7 w-7 text-primary-600 dark:text-primary-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
                </svg>
                <span class="text-xl font-black text-slate-850 dark:text-slate-100">SpillDosen <span class="text-primary-500">Admin</span></span>
            </div>

            <!-- Navigation Menu -->
            <div class="flex-1 h-0 overflow-y-auto pt-4 pb-4">
                <nav class="px-3 space-y-1">
                    @include('partials.sidebar-items-admin')
                </nav>
            </div>
        </div>
    </div>

    <!-- DESKTOP SIDEBAR -->
    <div :class="sidebarCollapsed ? 'w-20' : 'w-64'" class="hidden md:flex md:flex-shrink-0 flex-col bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-850 transition-all duration-300">
        <!-- Logo -->
        <div class="h-16 flex items-center px-6 border-b border-slate-100 dark:border-slate-850 justify-between">
            <div class="flex items-center space-x-2 overflow-hidden">
                <svg class="h-6 w-6 text-primary-600 dark:text-primary-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
                </svg>
                <span class="text-lg font-extrabold text-slate-800 dark:text-slate-100 transition-opacity duration-300" :class="sidebarCollapsed ? 'opacity-0 w-0' : 'opacity-100 w-auto'">SpillDosen <span class="text-primary-500">Admin</span></span>
            </div>
            <button @click="toggleSidebar()" class="p-1 rounded hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-400 focus:outline-none transition-colors duration-200">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Navigation Menu -->
        <div class="flex-1 flex flex-col overflow-y-auto pt-4 pb-4">
            <nav class="flex-1 px-3 space-y-1">
                @include('partials.sidebar-items-admin')
            </nav>
        </div>
    </div>

    <!-- MAIN APP CONTAINER -->
    <div class="flex flex-col w-0 flex-1 overflow-hidden">
        <!-- TOP NAVBAR -->
        <header class="h-16 z-10 flex-shrink-0 flex bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-850 shadow-sm transition-colors duration-300 sticky top-0">
            <button @click="mobileSidebarOpen = true" class="px-4 border-r border-slate-200 dark:border-slate-850 text-slate-500 focus:outline-none md:hidden">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div class="flex-1 px-4 sm:px-6 lg:px-8 flex justify-between">
                <!-- Search Bar Placeholder -->
                <div class="flex-1 flex items-center">
                    <div class="w-full max-w-lg">
                        @yield('search_bar')
                    </div>
                </div>

                <div class="ml-4 flex items-center space-x-3 md:ml-6">
                    <!-- Dark Mode Toggle -->
                    <button 
                        @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                        class="p-2 rounded-full text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none"
                    >
                        <svg x-show="darkMode" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707m12.728 12.728A9 9 0 115.636 5.636a9 9 0 0112.728 12.728z" />
                        </svg>
                        <svg x-show="!darkMode" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <!-- Notifications Dropdown -->
                    @include('partials.notifications-dropdown')

                    <!-- User Profile Dropdown -->
                    @include('partials.user-profile-dropdown')
                </div>
            </div>
        </header>

        <!-- CONTENT AREA -->
        <main class="flex-1 relative overflow-y-auto focus:outline-none py-6 px-4 sm:px-6 lg:px-8 flex flex-col justify-between">
            <div>
                <!-- Breadcrumbs -->
                @yield('breadcrumb')

                <!-- Main Section -->
                <div class="mt-4">
                    @yield('admin_content')
                </div>
            </div>

            <!-- Footer -->
            <x-footer />
        </main>
    </div>
</div>
@endsection
