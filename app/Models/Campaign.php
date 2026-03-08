<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'advertiser_id',
        'title',
        'description',
        'platform',
        'country',
        'budget',
        'min_followers',
        'deadline',
        'status',
    ];

    public function advertiser()
    {
        return $this->belongsTo(User::class, 'advertiser_id');
    }

    public function applications()
    {
        return $this->hasMany(CampaignApplication::class);
    }
}