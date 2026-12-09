<?php

namespace App\Models;

use App\Models\Concerns\HasAudit;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Lesson extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasAudit;

    protected $table = 't_lesson';

    protected $fillable = [
        'course_id', 'title', 'description', 'position',
        'video_path', 'video_original_name',
        'video_status', 'video_error',
        'created_by', 'updated_by', 'deleted_by',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function deleteVideoFile(): void
    {
        if ($this->video_path) {
            Storage::disk('local')->delete($this->video_path);
        }
    }

    protected static function booted(): void
    {
        static::deleting(function (Lesson $lesson) {
            $lesson->deleteVideoFile();
        });
    }
}
