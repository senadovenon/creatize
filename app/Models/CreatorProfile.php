<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'username',
        'platform',
        'channel_url',
        'followers',
        'bio',
        'country',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}