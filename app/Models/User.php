<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'cin',
        'phone_number',
        'status',
        'cin_image',
        'selfie_image',
        'password',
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
     * The attributes that should be appended to model's array form.
     *
     * @var list<string>
     */
    protected $appends = ['role'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Get user's role based on related tables
     */
    public function getRoleAttribute()
    {
        if ($this->superAdmin()->exists()) {
            return 'super_admin';
        }
        if ($this->owner()->exists()) {
        $owner = $this->owner;

        if (
            is_null($owner->subscription_end) ||
            Carbon::parse($owner->subscription_end)->isFuture()
        ) {
            return 'owner';
        }
    }
        if ($this->stadiumManager()->exists()) {
            return 'manager';
        }
        return 'client';
    }

    public function superAdmin()
    {
        return $this->hasOne(SuperAdmin::class, 'user_id');
    }

    public function owner()
    {
        return $this->hasOne(Owner::class, 'user_id');
    }

    public function stadiumManager()
    {
        return $this->hasMany(StadiumManager::class, 'user_id');
    }

    public function rentsAsClient()
    {
        return $this->hasMany(Rent::class, 'client_user_id');
    }

    public function rentsAsManager()
    {
        return $this->hasMany(Rent::class, 'manager_user_id');
    }

    public function managerSessions()
    {
        return $this->hasMany(ManagerSession::class, 'manager_user_id');
    }

    public function rentAnnulationRequests()
    {
        return $this->hasMany(RentAnnulationRequest::class, 'manager_user_id');
    }

    protected static function booted()
    {
        static::deleting(function($user) {
            if($user->cin_image) {
                Storage::disk('public')->delete($user->cin_image);
            }
            if($user->selfie_image) {
                Storage::disk('public')->delete($user->selfie_image);
            }
        });
    }
}