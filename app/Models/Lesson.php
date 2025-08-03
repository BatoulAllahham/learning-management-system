<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }



    public function views()
    {
        return $this->hasMany(View::class);
    }

    public function lessonPdfs(): HasMany
    {
        return $this->hasMany(LessonPdf::class);
    }


}
