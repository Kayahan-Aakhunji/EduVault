<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'subject',
        'description',
        'submission_date',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    protected static function booted()
    {
        static::deleting(function ($project) {
            foreach ($project->uploads as $upload) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($upload->file_path);
            }
            $project->uploads()->delete();
        });
    }

    public function uploads()
    {
        return $this->hasMany(Upload::class);
    }
}
