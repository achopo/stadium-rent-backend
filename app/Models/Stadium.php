<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    /** @use HasFactory<\Database\Factories\StadiumFactory> */
    use HasFactory;

    protected $fillable = [
        'owner_user_id',
        'name',
        'matricule',
        'number_players',
        'price_per_hour',
        'images',
        'latitude',
        'longitude',
        'surface_type',
        'working_schedule',
    ];

    protected $casts = [
        'images' => 'array',
        'working_schedule' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_user_id', 'user_id');
    }

    public function managers()
    {
        return $this->hasMany(StadiumManager::class, 'stadium_id');
    }

    public function rents()
    {
        return $this->hasMany(Rent::class, 'stadium_id');
    }

    public function earnings()
    {
        return $this->hasMany(OwnerEarning::class, 'stadium_id');
    }

    public function expenses()
    {
        return $this->hasMany(OwnerExpense::class, 'stadium_id');
    }

    public function managerSessions()
    {
        return $this->hasMany(ManagerSession::class, 'stadium_id');
    }
}
