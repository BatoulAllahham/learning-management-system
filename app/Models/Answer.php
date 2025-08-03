<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = [
        'question_id',
        'user_id',
        'option_id',
    ];

    public function option()
    {
        return $this->belongsTo(Option::class);
    }
}
