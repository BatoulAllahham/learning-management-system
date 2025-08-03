<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonPdf extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'title',
        'pdf_url',
        'image_pdf_url'
    ];

    public function lesson() :BelongsTo
    {
        return $this->belongsTo(Lesson::class,'lesson_id');
    }

}
