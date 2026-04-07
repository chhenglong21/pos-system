<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@100;300;400;700;900&family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&family=Moul&display=swap" rel="stylesheet">
    <title>POS Dashboard</title>
        <style>
            .sidebar-collapsed {
                width: 5rem;
            }
            .sidebar-expanded {
                width: 16rem;
            }
        </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        
    
    </head>
    <body class="bg-gray-100">
        <div class="flex">
            <!-- Sidebar -->
            <aside id="sidebar" class="sidebar-expanded bg-gray-900 h-auto text-white transition-all duration-300 ease-in-out flex flex-col">
                <!-- Logo -->
                <div class="p-4 flex items-center justify-between border-b border-gray-700">
                    <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-xl">P</div>
                    <span id="logoText" class="text-xl font-bold">POS System</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                    <a href="{{ url('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-blue-600 hover:bg-blue-700' : 'hover:bg-gray-800' }} rounded-lg transition">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    <span class="nav-text">Dashboard</span>
                    </a>
                    <a href="{{url('salepage')}}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('salepage') ? 'bg-blue-600 hover:bg-blue-700' : 'hover:bg-gray-800' }} transition">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    <span class="nav-text">Sales</span>
                    </a>
                    <a href="{{ url('products') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('products') ? 'bg-blue-600 hover:bg-blue-700' : 'hover:bg-gray-800' }} transition">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    <span class="nav-text">Products</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    <span class="nav-text">Customers</span>
                    </a>
                    <a href="{{ route('historypage') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('historypage') ? 'bg-blue-600 hover:bg-blue-700' : 'hover:bg-gray-800' }} hover:bg-gray-800 transition">
                       <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    <span class="nav-text">History</span>
                    </a>
                    <a href="{{ route('itemsale')}}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('itemsale') ? 'bg-blue-600 hover:bg-blue-700' : 'hover:bg-gray-800' }}  transition">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    <span class="nav-text">Item Sale</span>
                    </a>
                    <a href="{{ route('settingpage') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('settingpage') ? 'bg-blue-600 hover:bg-blue-700' : 'hover:bg-gray-800' }} transition">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    <span class="nav-text">Settings</span>
                    </a>
                    <a href="{{ route('companypage') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('companypage') ? 'bg-blue-600 hover:bg-blue-700' : 'hover:bg-gray-800' }} transition">
                        <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                        </svg>

                    <span class="nav-text">Company</span>
                    </a>
                </nav>

                <!-- User Profile -->

            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <!-- Header -->
                <header class="bg-white shadow-sm sticky top-0">
                    <div class="flex items-center justify-between px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <button id="toggleSidebar" class="text-gray-600 hover:text-gray-900 focus:outline-none">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                </svg>
                            </button>
                            <div>
                            <h1 class="text-2xl font-bold text-gray-900">Good Morning</h1>
                            <p class="text-sm text-gray-600">Welcome back, John!</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <button class="relative text-gray-600 hover:text-gray-900">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500"></span>
                            </button>
                            <div class="p-4 ">
                                <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center font-bold flex-shrink-0">JD</div>
                                    <div class="nav-text">
                                    <p class="font-medium text-sm">John Doe</p>
                                    <p class="text-xs text-gray-400">Admin</p>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                    </svg>

                                </div>
                            </div>
                        </div>

                    </div>
                </header>

                <div class="overflow-y-auto h-screen">
                    {{ $slot }}
                </div>
            </div>
        </div>



        <script>
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSidebar');
            const navTexts = document.querySelectorAll('.nav-text');
            const logoText = document.getElementById('logoText');

            toggleBtn.addEventListener('click', () => {
                if (sidebar.classList.contains('sidebar-expanded')) {
                        sidebar.classList.remove('sidebar-expanded');
                        sidebar.classList.add('sidebar-collapsed');
                        navTexts.forEach(text => text.style.display = 'none');
                        logoText.style.display = 'none';
                    } else {
                        sidebar.classList.remove('sidebar-collapsed');
                        sidebar.classList.add('sidebar-expanded');
                        navTexts.forEach(text => text.style.display = 'block');
                        logoText.style.display = 'block';
                    }
            });
        </script>


    </body>
</html>