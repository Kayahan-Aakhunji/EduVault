@extends('layouts.dashboard')

@section('header', 'Announcements')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Announcements Feed -->
        <div class="lg:col-span-2 space-y-6">
            @forelse($announcements as $announcement)
                <div
                    class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700 transition-all hover:shadow-xl">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $announcement->title }}</h2>
                            <span
                                class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 px-3 py-1 rounded-full whitespace-nowrap">
                                {{ $announcement->created_at->format('M d, Y') }}
                            </span>
                        </div>
                        <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 mb-6">
                            <p class="whitespace-pre-line leading-relaxed">{{ $announcement->message }}</p>
                        </div>
                        <div class="flex items-center pt-4 border-t border-gray-100 dark:border-gray-700">
                            <div
                                class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold mr-3">
                                {{ substr($announcement->teacher->name, 0, 1) }}
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Posted by <span
                                    class="font-semibold text-gray-700 dark:text-gray-200">{{ $announcement->teacher->name }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="bg-white dark:bg-gray-800 p-12 rounded-2xl shadow border border-gray-100 dark:border-gray-700 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
                        </path>
                    </svg>
                    <p class="text-gray-500 dark:text-gray-400 text-lg">No announcements yet.</p>
                </div>
            @endforelse
        </div>

        <!-- Create Announcement Form (Teachers Only) -->
        @if(Auth::user()->role === 'teacher')
            <div class="lg:col-span-1">
                <div
                    class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-6 border border-gray-100 dark:border-gray-700 sticky top-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Post Announcement</h3>

                    <form action="{{ route('announcements.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-2">Title</label>
                            <input type="text" name="title"
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors dark:text-white"
                                placeholder="E.g. Final Exam Schedule" required>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-2">Message</label>
                            <textarea name="message" rows="6"
                                class="w-full px-4 py-3 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors dark:text-white"
                                placeholder="Write your announcement here..." required></textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg shadow-indigo-500/30 transition-transform transform active:scale-95">
                            Post Announcement
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection