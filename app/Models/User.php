<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
}
