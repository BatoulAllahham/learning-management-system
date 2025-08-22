<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Conversation extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id'
    ];


    public function senders() :BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
    public function receivers() :BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

}
