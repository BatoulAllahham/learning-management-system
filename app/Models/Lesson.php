<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'video_url',
        'video_duration',
        'image_url',
        'is_free',
        'status',
        'lesson_order',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
