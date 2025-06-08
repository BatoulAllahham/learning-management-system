<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'rating',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

}
