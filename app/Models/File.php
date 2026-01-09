<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_type',
    ];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
