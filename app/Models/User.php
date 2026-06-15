<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Subscription;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
        'is_blocked',
        'chef_status',
        'profile_image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSubscribed()
    {
        return $this->subscription()
            ->where('status', 'active')
            ->whereDate('ends_at', '>=', now())
            ->exists();
    }

    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'user_id');
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)
            ->latestOfMany();
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
}