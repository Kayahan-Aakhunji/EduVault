<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Outfit:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="antialiased bg-gray-900 min-h-screen flex flex-col justify-center items-center overflow-hidden relative">

    <!-- Background Elements -->
    <div
        class="absolute top-0 left-0 w-96 h-96 bg-purple-600 rounded-full mix-blend-screen filter blur-[100px] opacity-30 animate-pulse">
    </div>
    <div
        class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-600 rounded-full mix-blend-screen filter blur-[100px] opacity-30 animate-pulse animation-delay-2000">
    </div>

    <div class="w-full sm:max-w-md px-6 py-4 glass text-white rounded-2xl shadow-2xl relative z-10">
        <div class="text-center mb-8">
            <a href="/" class="text-3xl font-bold tracking-tight text-white hover:text-indigo-300 transition">
                EduVault
            </a>
            <p class="mt-2 text-gray-300 text-sm">Create your student account.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div>
                <label class="block font-medium text-sm text-gray-300" for="name">Name</label>
                <input id="name"
                    class="block mt-1 w-full bg-white/5 p-2 fs-6 border border-gray-600 rounded-lg shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-400/20 text-white placeholder-gray-500 transition-all duration-200 hover:bg-white/10"
                    type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    placeholder="John Doe" />
                @error('name')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Profile Photo -->
            <div class="mt-4">
                <label class="block font-medium text-sm text-gray-300" for="profile_photo">Profile Photo</label>
                <input id="profile_photo"
                    class="block mt-1 w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 cursor-pointer focus:outline-none"
                    type="file" name="profile_photo" accept="image/*" />
                @error('profile_photo')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            @if(request()->routeIs('faculty.register'))
                <input type="hidden" name="role" value="faculty">
                <!-- Registration Code -->
                <div class="mt-4">
                    <label class="block font-medium text-sm text-gray-300" for="registration_code">Registration Code</label>
                    <input id="registration_code"
                        class="block mt-1 w-full bg-white/5 p-2 fs-6 border border-gray-600 rounded-lg shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-400/20 text-white placeholder-gray-500 transition-all duration-200 hover:bg-white/10"
                        type="text" name="registration_code" value="{{ old('registration_code') }}" required
                        placeholder="Enter code (123456)" />
                    @error('registration_code')
                        <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <!-- Email Address -->
            <div class="mt-4">
                <label class="block font-medium text-sm text-gray-300" for="email">Email</label>
                <input id="email"
                    class="block mt-1 w-full bg-white/5 p-2 fs-6 border border-gray-600 rounded-lg shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-400/20 text-white placeholder-gray-500 transition-all duration-200 hover:bg-white/10"
                    type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                    placeholder="name@example.com" />
                @error('email')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mt-4">
                <label class="block font-medium text-sm text-gray-300" for="password">Password</label>
                <input id="password"
                    class="block mt-1 w-full bg-white/5 p-2 fs-6 border border-gray-600 rounded-lg shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-400/20 text-white placeholder-gray-500 transition-all duration-200 hover:bg-white/10"
                    type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
                @error('password')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <label class="block font-medium text-sm text-gray-300" for="password_confirmation">Confirm
                    Password</label>
                <input id="password_confirmation"
                    class="block mt-1 w-full bg-white/5 p-2 fs-6 border border-gray-600 rounded-lg shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-400/20 text-white placeholder-gray-500 transition-all duration-200 hover:bg-white/10"
                    type="password" name="password_confirmation" required autocomplete="new-password"
                    placeholder="••••••••" />
                @error('password_confirmation')
                    <p class="text-sm text-red-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mt-6">
                <a class="underline text-sm text-gray-400 hover:text-white transition-colors"
                    href="{{ route('login') }}">
                    Already registered?
                </a>

                <button type="submit"
                    class="ms-3 inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-900 transition ease-in-out duration-150 shadow-lg shadow-indigo-600/30">
                    Register
                </button>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('input').forEach(input => {
                input.setAttribute('autocomplete', 'off');
            });
        });
    </script>
</body>

</html>