<?php

namespace App\Models;

use App\Enums\media_types;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'media_url',
        'media_types'
    ];

    protected $casts = [
        'media_types' => media_types::class,
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
