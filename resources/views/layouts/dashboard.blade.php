<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <x-toast />

    @if(session('success'))
        <script>
            document.addEventListener('alpine:init', () => {
                setTimeout(() => {
                    window.dispatchEvent(new CustomEvent('notify', { detail: { message: '{{ session('success') }}', type: 'success' } }));
                }, 500);
            });
        </script>
    @endif
    @if($errors->any())
        <script>
            document.addEventListener('alpine:init', () => {
                setTimeout(() => {
                    let msg = '{{ implode(' ', $errors->all()) }}';
                    window.dispatchEvent(new CustomEvent('notify', { detail: { message: msg, type: 'error' } }));
                }, 500);
            });
        </script>
    @endif

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main Content -->
        <main class="flex-1 md:ml-64 transition-all duration-300">
            <!-- Top Bar (Mobile Menu Trigger could go here) -->
            <header class="bg-white dark:bg-gray-800 shadow-sm py-4 px-6 md:hidden">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-xl">ProjectMgr</span>
                    <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                        class="text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </header>

            <div class="container mx-auto px-6 py-8">
                <!-- User Info Header -->
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                        @yield('header')
                    </h2>
                    <div class="flex items-center space-x-4">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                        <div
                            class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>

                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>