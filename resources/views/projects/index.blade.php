@extends('layouts.dashboard')

@section('header', 'Projects')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h3 class="text-gray-200 text-3xl font-medium hidden">Projects</h3>
        @if(Auth::user()->role === 'student')
            <a href="{{ route('projects.create') }}"
                class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-lg shadow-indigo-500/30 transition-all transform hover:scale-105 font-medium">Create
                New Project</a>
        @endif
    </div>

    <div
        class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr
                        class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase text-xs leading-normal tracking-wider">
                        <th class="py-4 px-6 text-left">Project Title</th>
                        <th class="py-4 px-6 text-left">Student</th>
                        <th class="py-4 px-6 text-center">Subject</th>
                        <th class="py-4 px-6 text-center">Due Date</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 dark:text-gray-300 text-sm font-medium">
                    @forelse($projects as $project)
                        <tr
                            class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="py-4 px-6 text-left whitespace-nowrap">
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400 mr-3 font-bold">
                                        {{ substr($project->title, 0, 1) }}
                                    </div>
                                    <span
                                        class="font-semibold text-gray-800 dark:text-white text-base">{{ $project->title }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-left">
                                <span>{{ $project->user->name }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span>{{ $project->subject }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span>{{ $project->submission_date }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span
                                    class="py-1 px-3 rounded-full text-xs font-bold uppercase
                                            {{ $project->status == 'approved' ? 'bg-green-100 text-green-700' : ($project->status == 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex item-center justify-center space-x-3">
                                    <a href="{{ route('projects.show', $project) }}"
                                        class="transform hover:text-indigo-500 hover:scale-110 transition-transform"
                                        title="View">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    @if(Auth::user()->id === $project->user_id)
                                        <a href="{{ route('projects.edit', $project) }}"
                                            class="transform hover:text-blue-500 hover:scale-110 transition-transform" title="Edit">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                            onsubmit="return confirm('Are you sure?');">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="transform hover:text-red-500 hover:scale-110 transition-transform"
                                                title="Delete">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-6 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                        </path>
                                    </svg>
                                    <p class="text-lg font-medium">No projects found.</p>
                                    @if(Auth::user()->role === 'student')
                                        <p class="text-sm">Get started by creating your first project!</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection