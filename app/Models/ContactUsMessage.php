<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\MessageType;
use App\Enums\MessageStatus;

class ContactUsMessage extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'message_type',
        'content',
        'status',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }



    protected $casts = [
        'message_type' => MessageType::class,
        'status' => MessageStatus::class,

    ];
}
