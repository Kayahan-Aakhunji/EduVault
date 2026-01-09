<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Faculty Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">



            <!-- Pending Reviews Section -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center">
                    <span
                        class="bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">PENDING</span>
                    Resources Awaiting Review
                </h3>

                <div class="shadow-sm rounded-lg overflow-hidden bg-white/5">
                    @forelse($pendingResources as $resource)
                        <div
                            class="relative p-6 border-b border-gray-200 dark:border-gray-700 last:border-b-0 hover:bg-gray-50 dark:hover:bg-white/5 transition">
                            <a href="{{ route('faculty.resources.show', $resource) }}"
                                class="absolute inset-0 z-0 focus:outline-none"><span class="sr-only">View
                                    Resource</span></a>
                            <div class="flex flex-col md:flex-row justify-between md:items-center gap-4 relative z-10">
                                <div class="flex-1">
                                    <div class="flex items-center mb-1">
                                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ $resource->title }}
                                        </h4>
                                        <span
                                            class="ml-3 text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">{{ $resource->subject }}</span>
                                    </div>
                                    <p class="text-gray-600 dark:text-gray-300 text-sm mb-2">{{ $resource->description }}
                                    </p>
                                    <div class="flex items-center text-xs text-gray-500">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        Author: <span
                                            class="font-medium ml-1 text-gray-700 dark:text-gray-300">{{ $resource->student->name }}</span>
                                        <span class="mx-2">•</span>
                                        <span>Submitted {{ $resource->created_at->diffForHumans() }}</span>
                                        <span class="mx-2">•</span>
                                        <span>{{ $resource->files->count() }} Files</span>
                                    </div>

                                    <!-- Files List -->
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach($resource->files as $file)
                                            <a href="{{ Storage::url($file->file_path) }}" target="_blank"
                                                class="inline-flex items-center px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs rounded hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                                    </path>
                                                </svg>
                                                {{ $file->original_name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <form action="{{ route('faculty.users.block', $resource->student) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to BLOCK this student?');">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-red-100 hover:text-red-700 font-medium text-sm transition transition-colors mr-2"
                                            title="Block User">
                                            Block
                                        </button>
                                    </form>

                                    <form action="{{ route('faculty.resources.reject', $resource) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 font-medium text-sm transition transition-colors">Reject</button>
                                    </form>

                                    <form action="{{ route('faculty.resources.approve', $resource) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-lg shadow-green-500/30 font-medium text-sm transition">Approve</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">No pending reviews</h3>
                            <p class="mt-1 text-sm text-gray-500">Good job! All submissions have been processed.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Approved History (Brief) -->
            <div>
                <h3 class="text-lg font-bold text-gray-700 dark:text-gray-300 mb-4 opacity-75">Recently Approved</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($approvedResources as $resource)
                        <a href="{{ route('faculty.resources.show', $resource) }}"
                            class="bg-white/5 p-4 rounded-xl opacity-75 hover:opacity-100 transition block">
                            <h5 class="font-bold text-gray-800 dark:text-white truncate">{{ $resource->title }}</h5>
                            <div class="mt-2 flex items-center justify-between text-xs">
                                <span class="text-gray-500">
                                    Approved {{ $resource->reviewed_at->diffForHumans() }}
                                </span>

                                <span class="text-green-600 dark:text-green-400 font-medium">
                                    By <i>{{ $resource->reviewer->name }}</i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>