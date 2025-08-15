<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;


class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'commentable_id',
        'commentable_type',
        'comment_parent_id',
        'content',
    ];

    /**
     * Get the owning commentable model (Post or Lesson).
     */
    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user who authored the comment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the parent comment of this comment.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'comment_parent_id');
    }

    /**
     * Get all the replies for this comment.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'comment_parent_id');
    }
}
