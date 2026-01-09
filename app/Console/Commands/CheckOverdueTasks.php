<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;
use Illuminate\Support\Facades\Mail;
use App\Mail\TaskReminder;

class CheckOverdueTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:check-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for overdue tasks and send reminders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $overdueTasks = Task::where('due_date', '<', now())
            ->where('status', '!=', 'completed')
            ->get();

        foreach ($overdueTasks as $task) {
            // Assuming we want to notify the project owner
            $user = $task->project->user;

            // Simple reminder email logic (avoid spamming in real app)
            // For this demo, we just log it or send if mail is configured
            // Mail::to($user->email)->send(new TaskReminder($task));

            $this->info("Overdue task found: {$task->title} for user {$user->name}");
        }

        $this->info('Overdue tasks check complete.');
    }
}
