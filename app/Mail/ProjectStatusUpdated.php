<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProjectStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $project;
    public $status;

    public function __construct(Project $project, string $status)
    {
        $this->project = $project;
        $this->status = $status;
    }

    public function build()
    {
        return $this->subject("Project {$this->status}: {$this->project->title}")
            ->view('emails.project_status');
    }
}
