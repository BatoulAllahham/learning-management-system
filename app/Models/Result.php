<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'user_id',
        'quiz_id',
        "total_questions",
        'correct_answers',
        'wrong_answers',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
