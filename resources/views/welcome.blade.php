<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduVault - Academic Resource Platform</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Outfit:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        .blob {
            animation: blob 7s infinite;
        }

        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }
    </style>
</head>

<body
    class="antialiased bg-gray-900 overflow-hidden relative min-h-screen flex flex-col items-center justify-center selection:bg-indigo-500 selection:text-white">

    <!-- Background Effects -->
    <div
        class="absolute top-0 left-0 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-50 blob">
    </div>
    <div
        class="absolute top-0 right-0 translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-50 blob animation-delay-2000">
    </div>
    <div
        class="absolute -bottom-32 left-20 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-[128px] opacity-50 blob animation-delay-4000">
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 text-center">
        <div class="mb-8 flex justify-center">
            <div class="p-4 bg-white/10 backdrop-blur-lg rounded-2xl shadow-xl border border-white/20">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                    </path>
                </svg>
            </div>
        </div>

        <h1 class="text-5xl md:text-7xl font-bold tracking-tight text-white mb-6 drop-shadow-lg">
            Welcome to <span
                class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">EduVault</span>
        </h1>

        <p class="mt-4 text-xl text-gray-300 max-w-2xl mx-auto mb-10 leading-relaxed">
            The secure platform for academic resource sharing and faculty review.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/student/dashboard') }}"
                        class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-full shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-105 backdrop-blur-sm border border-transparent">
                        Student Dashboard
                    </a>
                    @if(auth()->user()->role === 'faculty')
                        <a href="{{ url('/faculty/dashboard') }}"
                            class="px-8 py-4 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-full shadow-lg transition-all transform hover:scale-105">
                            Faculty Dashboard
                        </a>
                    @endif
                @else
                    <div class="flex flex-col gap-4 text-center items-center">
                        <div class="flex gap-4">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-full shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-105 border border-indigo-500 text-sm">
                                    Register as Student
                                </a>
                            @endif

                            <a href="{{ route('faculty.register') }}"
                                class="px-6 py-3 bg-purple-600/80 hover:bg-purple-600 text-white font-semibold rounded-full shadow-lg transition-all transform hover:scale-105 text-sm">
                                Register as Faculty
                            </a>
                        </div>
                        <a href="{{ route('login') }}"
                            class="px-8 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-full shadow-lg backdrop-blur-md border border-white/30 transition-all transform hover:scale-105"
                            style="max-width: 150px;">
                            Login
                        </a>
                    </div>
                @endauth
            @endif
        </div>

        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-white/80">
            <div
                class="p-6 bg-white/5 backdrop-blur-md rounded-2xl border border-white/10 hover:border-white/20 transition-colors">
                <h3 class="font-bold text-xl text-white mb-2">Resource Library</h3>
                <p>Access curated study materials and resources securely.</p>
            </div>
            <div
                class="p-6 bg-white/5 backdrop-blur-md rounded-2xl border border-white/10 hover:border-white/20 transition-colors">
                <h3 class="font-bold text-xl text-white mb-2">Faculty Review</h3>
                <p>Ensure quality through our comprehensive review system.</p>
            </div>
            <div
                class="p-6 bg-white/5 backdrop-blur-md rounded-2xl border border-white/10 hover:border-white/20 transition-colors">
                <h3 class="font-bold text-xl text-white mb-2">Secure Platform</h3>
                <p>Your content is protected with role-based access control.</p>
            </div>
        </div>
    </div>

    <footer class="absolute bottom-4 w-full text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} Project Management System. All rights reserved.
    </footer>
</body>

</html>