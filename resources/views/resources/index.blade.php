<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Browse Resources') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($resources as $resource)
                    <a href="{{ route(Auth::user()->role . '.resources.show', $resource) }}"
                        class="bg-white/5 rounded-xl overflow-hidden p-5 transition hover:scale-[1.02] duration-200 group relative block h-full">

                        <div class="flex justify-between items-start mb-2">
                            <span class="px-2 py-1 text-xs font-semibold rounded-md bg-indigo-100 text-indigo-700">
                                {{ $resource->subject }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $resource->created_at->diffForHumans() }}</span>
                        </div>

                        <h4 class="text-lg font-bold text-gray-800 dark:text-white truncate mb-1"
                            title="{{ $resource->title }}">{{ $resource->title }}</h4>

                        <div class="flex flex-col text-xs text-gray-500 mb-3">
                            <span class="mb-1">by {{ $resource->student->name }}</span>
                            @if($resource->reviewer)
                                <span class="text-green-600 dark:text-green-400">Approved By:
                                    {{ $resource->reviewer->name }}</span>
                            @endif
                        </div>

                        <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-3 mb-4">
                            {{ $resource->description }}
                        </p>

                        <div
                            class="flex items-center space-x-2 text-xs text-gray-400 border-t border-gray-100 dark:border-gray-700 pt-3 mt-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                </path>
                            </svg>
                            <span>{{ $resource->files_count ?? $resource->files->count() }} files attached</span>
                        </div>
                    </a>
                @empty
                    <div
                        class="col-span-full text-center py-12 bg-white/5 rounded-xl border border-dashed border-gray-300 dark:border-gray-700">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">No approved resources found.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $resources->links() }}
            </div>

        </div>
    </div>
</x-app-layout>