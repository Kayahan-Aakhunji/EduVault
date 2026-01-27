<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $resource->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/5 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-start mb-6">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            @if($resource->status === 'approved') bg-green-100 text-green-800
                            @elseif($resource->status === 'rejected') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ ucfirst($resource->status) }}
                        </span>
                        <h3 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $resource->title }}</h3>
                        <p class="text-sm text-indigo-500 font-medium">{{ $resource->subject }}</p>
                    </div>

                    @if(Auth::check() && Auth::id() === $resource->student_id && !Auth::user()->is_blocked)
                        <div class="flex space-x-2">
                            <a href="{{ route('student.resources.edit', $resource) }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Edit
                            </a>
                            <form action="{{ route('student.resources.destroy', $resource) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this resource? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <div class="prose dark:prose-invert max-w-none mb-8">
                    <p class="whitespace-pre-line text-gray-700 dark:text-gray-300">{{ $resource->description }}</p>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Attached Files</h4>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4"
                        x-data="{ lightboxOpen: false, lightboxSrc: '' }">
                        @foreach($resource->files as $file)
                            @if($file->file_type === 'image')
                                <div @click="lightboxOpen = true; lightboxSrc = '{{ asset('storage/' . $file->file_path) }}'"
                                    class="cursor-pointer group relative aspect-square bg-gray-100 dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:shadow-lg transition">
                                    <img src="{{ asset('storage/' . $file->file_path) }}" alt="{{ $file->original_name }}"
                                        class="w-full h-full object-cover transition duration-300 group-hover:scale-110">
                                    <div
                                        class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition duration-300 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transform scale-75 group-hover:scale-100 transition duration-300"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                            @elseif($file->file_type === 'pdf')
                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                                    class="group relative aspect-square bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-gray-400 dark:hover:border-gray-500 hover:shadow-md transition flex flex-col items-center justify-center p-2 text-center">
                                    <svg class="w-16 h-16 text-gray-400 dark:text-gray-500 mb-2 group-hover:scale-110 transition duration-300"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path
                                            d="M14 2v6h6M10 17H7.5a.5.5 0 01-.5-.5V14a.5.5 0 01.5-.5H10a2 2 0 010 4zm0-3H8v2h2v-2z"
                                            fill="currentColor" />
                                    </svg>
                                    <span
                                        class="text-xs font-medium text-gray-700 dark:text-gray-300 truncate w-full px-2">{{ $file->original_name }}</span>
                                    <span class="text-[10px] text-gray-400 mt-1 uppercase tracking-wider">PDF Document</span>
                                </a>
                            @elseif($file->file_type === 'ppt' || str_contains($file->mime_type, 'presentation'))
                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                                    class="group relative aspect-square bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-gray-400 dark:hover:border-gray-500 hover:shadow-md transition flex flex-col items-center justify-center p-2 text-center">
                                    <svg class="w-16 h-16 text-gray-400 dark:text-gray-500 mb-2 group-hover:scale-110 transition duration-300"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" fill="none"
                                            stroke="currentColor" stroke-width="2" />
                                        <path d="M8 11h8M8 15h5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" />
                                    </svg>
                                    <span
                                        class="text-xs font-medium text-gray-700 dark:text-gray-300 truncate w-full px-2">{{ $file->original_name }}</span>
                                    <span class="text-[10px] text-gray-400 mt-1 uppercase tracking-wider">Presentation</span>
                                </a>
                            @else
                                <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank"
                                    class="group relative aspect-square bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-indigo-500 dark:hover:border-indigo-500 hover:shadow-md transition flex flex-col items-center justify-center p-2 text-center">
                                    <svg class="w-16 h-16 text-gray-400 mb-2 group-hover:scale-110 transition duration-300"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span
                                        class="text-xs font-medium text-gray-700 dark:text-gray-300 truncate w-full px-2">{{ $file->original_name }}</span>
                                </a>
                            @endif
                        @endforeach

                        <!-- Lightbox Modal -->
                        <div x-show="lightboxOpen" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0" @keydown.escape.window="lightboxOpen = false"
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
                            style="display: none;">

                            <button @click="lightboxOpen = false"
                                class="absolute top-4 right-4 text-white hover:text-gray-300 focus:outline-none">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>

                            <img :src="lightboxSrc" class="max-w-full max-h-full object-contain shadow-2xl rounded-sm"
                                @click.outside="lightboxOpen = false">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>