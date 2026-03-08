<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvertiserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'company_name',
        'website',
        'description',
        'country',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}