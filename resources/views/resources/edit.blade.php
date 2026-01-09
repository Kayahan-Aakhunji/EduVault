<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Resource') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/5 overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(Auth::user()->is_blocked)
                    <div class="text-red-500 p-4 mb-6">
                        <p class="font-bold">Access Restricted</p>
                        <p>You have been blocked from editing resources. Reason: {{ Auth::user()->blocked_reason }}
                        </p>
                    </div>
                @else

                    <form method="POST" action="{{ route('student.resources.update', $resource) }}" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Resource
                                Title</label>
                            <input type="text" name="title" id="title" required value="{{ old('title', $resource->title) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 sm:text-sm p-3"
                                placeholder="e.g. History of Modern Art">
                            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Subject -->
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Subject
                                / Course</label>
                            <select name="subject" id="subject" required
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 sm:text-sm p-3">
                                <option value="" disabled>Select a Course</option>
                                @foreach(['BCA', 'BBA', 'B.Tech', 'B.Com', 'B.Sc', 'MBA', 'MCA', 'BA'] as $course)
                                    <option value="{{ $course }}" {{ old('subject', $resource->subject) == $course ? 'selected' : '' }}>
                                        {{ $course }}
                                    </option>
                                @endforeach
                            </select>
                            @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                            <textarea name="description" id="description" rows="4" required
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 sm:text-sm p-3"
                                placeholder="Provide a brief summary of the resource...">{{ old('description', $resource->description) }}</textarea>
                            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Files -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Attachments</label>
                            
                            <div class="mb-2 p-3 bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 text-sm rounded-md">
                                <span class="font-bold">Note:</span> Uploading new files will <span class="font-bold">replace all existing files</span>. Leave empty to keep current files.
                            </div>

                             <!-- Existing Files Display -->
                             @if($resource->files->count() > 0)
                                <div class="mb-4">
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Current Files:</p>
                                    <ul class="list-disc list-inside text-sm text-gray-600 dark:text-gray-300">
                                        @foreach($resource->files as $file)
                                            <li>{{ $file->original_name }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div
                                class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-700 border-dashed rounded-md hover:border-indigo-500 transition-colors bg-white/5 relative group cursor-pointer">

                                <label for="files" class="absolute inset-0 w-full h-full cursor-pointer z-10"></label>
                                <input id="files" name="files[]" type="file" multiple class="sr-only"
                                    accept=".pdf,.ppt,.pptx,.jpg,.jpeg,.png" onchange="updateFileList()">

                                <div class="space-y-1 text-center pointer-events-none">
                                    <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-indigo-500 transition-colors"
                                        stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 dark:text-gray-400 justify-center">
                                        <span
                                            class="relative rounded-md font-medium text-indigo-600 group-hover:text-indigo-500">
                                            Upload new files
                                        </span>
                                        <p class="pl-1">or drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PDF, PPT, JPG, PNG up to 20MB</p>
                                </div>
                            </div>
                            <!-- Selected Files List -->
                            <div id="fileList" class="mt-2 space-y-2"></div>

                            <script>
                                function updateFileList() {
                                    const input = document.getElementById('files');
                                    const list = document.getElementById('fileList');
                                    const MAX_FILES = 10;

                                    list.innerHTML = '';

                                    if (input.files.length > MAX_FILES) {
                                        alert(`You can only upload a maximum of ${MAX_FILES} files.`);
                                        input.value = ''; // Clear selection
                                        return;
                                    }

                                    if (input.files.length > 0) {
                                        for (let i = 0; i < input.files.length; i++) {
                                            const file = input.files[i];
                                            const div = document.createElement('div');
                                            div.className = 'text-sm text-gray-300 flex items-center bg-gray-700/50 p-2 rounded';
                                            div.innerHTML = `
                                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                            </svg>
                                                            ${file.name}
                                                            <span class="ml-auto text-xs text-gray-500">${(file.size / 1024 / 1024).toFixed(2)} MB</span>
                                                        `;
                                            list.appendChild(div);
                                        }
                                    }
                                }
                            </script>
                            @error('files.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="submit"
                                class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-indigo-500/30">
                                Update Resource
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
