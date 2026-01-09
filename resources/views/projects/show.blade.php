@extends('layouts.dashboard')

@section('header', 'Project Details')

@section('content')
    <div x-data="projectManager({{ $project->id }}, {{ $project->tasks->toJson() }}, {{ $project->feedback->load('teacher')->toJson() }})">
        
        <!-- Header Actions -->
        <div class="flex flex-col sm:flex-row justify-end items-start sm:items-center mb-6 gap-4">            
            @if(Auth::user()->role === 'teacher' && $project->status === 'pending')
                <div class="flex space-x-2">
                    <form action="{{ route('projects.approve', $project) }}" method="POST" class="inline">
                        @csrf @method('PATCH')
                        <button class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-lg shadow-md transition-transform hover:-translate-y-0.5">Approve</button>
                    </form>
                    <form action="{{ route('projects.reject', $project) }}" method="POST" class="inline">
                         @csrf @method('PATCH')
                        <button class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg shadow-md transition-transform hover:-translate-y-0.5">Reject</button>
                    </form>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Details & Tasks -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Project Info Card -->
                <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-8 border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-start mb-2">
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $project->title }}</h1>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wide
                            {{ $project->status === 'approved' ? 'bg-green-100 text-green-800' : 
                            ($project->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ $project->status }}
                        </span>
                    </div>
                    <div class="flex items-center text-gray-500 dark:text-gray-400 text-sm mb-6 space-x-4">
                        <span>{{ $project->subject }}</span>
                        <span>&bull;</span>
                        <span>Due: {{ $project->submission_date }}</span>
                    </div>
                    
                    <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300">
                        <p class="whitespace-pre-line">{{ $project->description }}</p>
                    </div>

                    <!-- File Uploads Section -->
                    <div class="mt-8 pt-8 border-t border-gray-100 dark:border-gray-700">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            Attachments
                        </h3>
                        
                        <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-6 gap-3 mb-6">
                            @foreach($project->uploads as $upload)
                                <a href="{{ Storage::url($upload->file_path) }}" target="_blank" class="block group relative">
                                    <div class="aspect-square bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-600 group-hover:shadow-md transition-all">
                                        @if($upload->type === 'image')
                                            <img src="{{ Storage::url($upload->file_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 group-hover:text-red-500 transition-colors">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                <span class="text-[10px] font-bold mt-1">PDF</span>
                                            </div>
                                        @endif
                                        
                                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span class="text-white text-xs font-medium">View</span>
                                        </div>
                                    </div>
                                    <p class="mt-1 text-[10px] text-gray-600 dark:text-gray-400 truncate">{{ $upload->original_name }}</p>
                                </a>
                            @endforeach
                        </div>

                        @if(Auth::user()->id === $project->user_id)
                            <form action="{{ route('uploads.store', $project) }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4 border border-dashed border-gray-300 dark:border-gray-600 text-center hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors cursor-pointer relative">
                                @csrf
                                <input type="file" name="file" onchange="this.form.submit()" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <span class="text-sm text-gray-500 dark:text-gray-400 font-medium">Click to upload Image or PDF</span>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Tasks Section (AJAX) -->
                <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-8 border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Tasks</h3>
                        <span class="text-xs font-medium px-2 py-1 bg-indigo-100 text-indigo-700 rounded-full" x-text="tasks.length + ' Tasks'"></span>
                    </div>

                    @if(Auth::user()->id === $project->user_id)
                        <div class="mb-6">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                <div class="md:col-span-5">
                                    <input type="text" x-model="newTask.title" placeholder="New Task Title" 
                                        class="w-full px-4 py-3 rounded-lg bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors text-sm dark:text-white">
                                </div>
                                <div class="md:col-span-3">
                                     <select x-model="newTask.priority" class="w-full px-4 py-3 rounded-lg bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors text-sm dark:text-white">
                                         <option value="low">Low</option>
                                         <option value="medium">Medium</option>
                                         <option value="high">High</option>
                                     </select>
                                </div>
                                <div class="md:col-span-3">
                                    <input type="date" x-model="newTask.due_date" 
                                        class="w-full px-4 py-3 rounded-lg bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-gray-600 focus:ring-2 focus:ring-indigo-200 transition-colors text-sm dark:text-white">
                                </div>
                                <div class="md:col-span-1">
                                    <button @click="addTask" class="w-full h-full flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-3">
                        <template x-for="(task, index) in tasks" :key="task.id">
                            <div class="flex items-center justify-between p-2 px-3 bg-white dark:bg-gray-700 border border-gray-100 dark:border-gray-600 rounded-xl hover:shadow-md transition-shadow">
                                <div class="flex items-center space-x-4">
                                    <div :class="{
                                        'bg-green-100 text-green-600': task.status === 'completed',
                                        'bg-yellow-100 text-yellow-600': task.status === 'in_progress',
                                        'bg-gray-100 text-gray-500': task.status === 'pending'
                                    }" class="p-2 rounded-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 dark:text-gray-200" 
                                           :class="{ 'line-through text-gray-400': task.status === 'completed' }" 
                                           x-text="task.title"></p>
                                        <div class="flex items-center space-x-2 text-xs text-gray-500">
                                            <span x-text="task.due_date"></span>
                                            <span>&bull;</span>
                                            <span class="uppercase" x-text="task.priority"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-2">
                                    @if(Auth::user()->id === $project->user_id)
                                        <select @change="updateTaskStatus(task.id, $event.target.value)" :value="task.status" 
                                            class="text-xs bg-gray-50 dark:bg-gray-600 p-2 border-none rounded-lg focus:ring-0 cursor-pointer">
                                            <option value="pending">Pending</option>
                                            <option value="in_progress">In Progress</option>
                                            <option value="completed">Completed</option>
                                        </select>
                                        <button @click="deleteTask(task.id, index)" class="text-gray-400 hover:text-red-500 p-2 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    @else
                                        <span class="text-xs font-bold px-2 py-1 bg-gray-100 dark:bg-gray-600 rounded" x-text="task.status.replace('_', ' ')"></span>
                                    @endif
                                </div>
                            </div>
                        </template>
                        <div x-show="tasks.length === 0" class="text-center py-8 text-gray-500">
                            No tasks yet.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: History & Feedback -->
            <div class="space-y-8">
                <!-- Feedback Section (AJAX) -->
                <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-6 border border-gray-100 dark:border-gray-700 h-fit sticky top-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Feedback</h3>
                    
                    <div class="space-y-4 mb-6 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                        <template x-for="fb in feedbacks" :key="fb.id">
                            <div class="bg-indigo-50 dark:bg-indigo-900/20 p-4 rounded-xl border border-indigo-100 dark:border-indigo-800/30">
                                <p class="text-sm text-gray-800 dark:text-gray-200 leading-relaxed" x-text="fb.comment"></p>
                                <div class="mt-3 flex items-center justify-between text-xs text-indigo-500">
                                    <span class="font-bold flex items-center">
                                        <div class="w-4 h-4 rounded-full bg-indigo-200 mr-2"></div>
                                        <span x-text="fb.teacher.name"></span>
                                    </span>
                                    <span x-text="new Date(fb.created_at).toLocaleDateString()"></span>
                                </div>
                            </div>
                        </template>
                         <div x-show="feedbacks.length === 0" class="text-center py-4 text-gray-400 text-sm italic">
                            No feedback yet.
                        </div>
                    </div>

                    @if(Auth::user()->role === 'teacher')
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                            <textarea x-model="newFeedback" rows="3" 
                                class="w-full rounded-lg border-gray-300 p-2 dark:border-gray-600 text-sm focus:ring-indigo-500 mb-3 bg-gray-50 dark:bg-gray-700 dark:text-white" 
                                placeholder="Write your feedback here..."></textarea>
                            <button @click="addFeedback" class="w-full bg-gray-900 hover:bg-gray-800 dark:bg-indigo-600 dark:hover:bg-indigo-700 text-white font-medium py-2 rounded-lg transition-colors shadow-lg">
                                Post Feedback
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
             Alpine.data('projectManager', (projectId, initialTasks, initialFeedbacks) => ({
                tasks: initialTasks,
                feedbacks: initialFeedbacks,
                newTask: { title: '', priority: 'medium', due_date: '' },
                newFeedback: '',
                
                addTask() {
                    if(!this.newTask.title.trim() || !this.newTask.due_date) {
                         $dispatch('notify', { message: 'Please provide both a Title and a Due Date.', type: 'error' });
                         return;
                    }

                    fetch(`/projects/${projectId}/tasks`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                        body: JSON.stringify(this.newTask)
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.tasks.push(data.task);
                        this.newTask.title = '';
                        this.newTask.due_date = '';
                        $dispatch('notify', { message: 'Task added', type: 'success' });
                    });
                },

                updateTaskStatus(taskId, status) {
                    fetch(`/tasks/${taskId}/status`, {
                        method: 'PATCH',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                        body: JSON.stringify({ status: status })
                    })
                    .then(res => {
                        if(res.ok) {
                            let task = this.tasks.find(t => t.id === taskId);
                            if(task) task.status = status;
                            $dispatch('notify', { message: 'Status updated', type: 'success' });
                        }
                    });
                },

                deleteTask(taskId, index) {
                    if(!confirm('Are you sure?')) return;
                    fetch(`/tasks/${taskId}`, {
                        method: 'DELETE',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
                    })
                    .then(res => {
                         if(res.ok) {
                             this.tasks.splice(index, 1);
                             $dispatch('notify', { message: 'Task deleted', type: 'success' });
                         }
                    });
                },

                addFeedback() {
                    if(!this.newFeedback) return;
                    fetch(`/projects/${projectId}/feedback`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                        body: JSON.stringify({ comment: this.newFeedback })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.feedbacks.unshift(data.feedback);
                        this.newFeedback = '';
                        $dispatch('notify', { message: 'Feedback posted', type: 'success' });
                    });
                }
            }));
        });
    </script>
@endsection
