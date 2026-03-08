<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\AdvertiserProfile;
use App\Models\CreatorProfile;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'approval_status',
        'rejection_reason'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function creatorProfile()
    {
        return $this->hasOne(\App\Models\CreatorProfile::class);
    }

    public function advertiserProfile()
    {
        return $this->hasOne(\App\Models\AdvertiserProfile::class);
    }

    public function campaigns()
    {
        return $this->hasMany(\App\Models\Campaign::class, 'advertiser_id');
    }

    public function applications()
    {
        return $this->hasMany(\App\Models\CampaignApplication::class, 'creator_id');
    }
}
