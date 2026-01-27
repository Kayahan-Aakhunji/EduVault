<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Student Dashboard') }}
            </h2>
            <a href="{{ route('student.resources.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-500 transition shadow-lg shadow-indigo-500/30 font-medium text-sm">
                + Upload New Resource
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">



            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Status Cards -->
                <div class="bg-white/5 p-6 rounded-2xl border-l-4 border-indigo-500">
                    <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">My Resources</div>
                    <div class="mt-2 text-3xl font-bold text-gray-800 dark:text-gray-100">{{ $resources->count() }}
                    </div>
                </div>

                <div class="bg-white/5 p-6 rounded-2xl border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">Approved</div>
                    <div class="mt-2 text-3xl font-bold text-gray-800 dark:text-gray-100">
                        {{ $resources->where('status', 'approved')->count() }}
                    </div>
                </div>

                <div class="bg-white/5 p-6 rounded-2xl border-l-4 border-yellow-500">
                    <div class="text-gray-500 text-sm font-medium uppercase tracking-wider">Pending Review</div>
                    <div class="mt-2 text-3xl font-bold text-gray-800 dark:text-gray-100">
                        {{ $resources->where('status', 'draft')->count() }}
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">My Uploads</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($resources as $resource)
                        <a href="{{ route('student.resources.show', $resource) }}"
                            class="block h-full bg-white/5 rounded-xl overflow-hidden p-5 transition hover:scale-[1.02] duration-200 group relative">
                            <div class="flex justify-between items-start mb-2">
                                <span class="px-2 py-1 text-xs font-semibold rounded-md 
                                                                    @if($resource->status === 'approved') bg-green-100 text-green-800
                                                                    @elseif($resource->status === 'rejected') bg-red-100 text-red-800
                                                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($resource->status) }}
                                </span>
                                <span class="text-xs text-gray-400">{{ $resource->created_at->diffForHumans() }}</span>
                            </div>

                            <h4 class="text-lg font-bold text-gray-800 dark:text-white truncate"
                                title="{{ $resource->title }}">{{ $resource->title }}</h4>
                            <div class="mb-3">
                                <p class="text-sm text-indigo-500 font-medium">{{ $resource->subject }}</p>
                                @if($resource->reviewer)
                                    <p class="text-xs text-gray-500 mt-1">Reviewed By: {{ $resource->reviewer->name }}</p>
                                @endif
                            </div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-2 mb-4">
                                {{ $resource->description }}
                            </p>

                            <div
                                class="flex items-center space-x-2 text-xs text-gray-400 border-t border-gray-100 dark:border-gray-700 pt-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                    </path>
                                </svg>
                                <span>{{ $resource->files->count() }} files attached</span>
                            </div>
                        </a>
                    @empty
                        <div
                            class="col-span-full text-center py-12 bg-white/5 rounded-xl border border-dashed border-gray-300 dark:border-gray-700">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                </path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">No resources uploaded yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>