@extends('layouts.dashboard')

@section('header', 'Create New Project')

@section('content')
    <div class="max-w-2xl mx-auto" x-data="{
            form: {
                title: '',
                subject: '',
                description: '',
                submission_date: ''
            },
            loading: false,
            submit() {
                this.loading = true;
                fetch('{{ route('projects.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify(this.form)
                })
                .then(res => res.json().then(data => ({status: res.status, body: data})))
                .then(res => {
                    this.loading = false;
                    if (res.status === 200) {
                        $dispatch('notify', { message: res.body.message, type: 'success' });
                        setTimeout(() => window.location.href = res.body.redirect, 1000);
                    } else if (res.status === 422) {
                         // Simple error handling - you could map errors to fields
                         let msg = Object.values(res.body.errors).flat().join('\n');
                         $dispatch('notify', { message: 'Validation Failed', type: 'error' });
                         // Also show alert or specific errors
                         alert(msg); // Or better, use proper error binding if time permits
                    } else {
                        $dispatch('notify', { message: 'Something went wrong.', type: 'error' });
                    }
                })
                .catch(err => {
                    this.loading = false;
                    $dispatch('notify', { message: 'Network error.', type: 'error' });
                });
            }
        }">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 p-8">
            <form @submit.prevent="submit">

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-2">Project Title</label>
                    <input type="text" x-model="form.title"
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors"
                        placeholder="e.g. AI Research System" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-2">Subject/Course</label>
                    <input type="text" x-model="form.subject"
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors"
                        placeholder="e.g. Computer Science 101" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-2">Description</label>
                    <textarea x-model="form.description" rows="5"
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors"
                        required></textarea>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-semibold mb-2">Submission Date</label>
                    <input type="date" x-model="form.submission_date"
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors"
                        required>
                </div>

                <div class="flex items-center justify-end">
                    <a href="{{ route('projects.index') }}"
                        class="text-gray-500 hover:text-gray-700 mr-6 font-medium">Cancel</a>
                    <button type="submit" :disabled="loading"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg shadow-indigo-500/30 transform transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center">
                        <svg x-show="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        <span x-text="loading ? 'Creating...' : 'Create Project'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection