<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'stadium_id',
        'rent_datetime',
        'client_user_id',
        'manager_user_id',
        'external_client_name',
        'external_client_phone',
        'status',
    ];

    protected $casts = [
        'rent_datetime' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class, 'stadium_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }

    public function annulationRequests()
    {
        return $this->hasMany(RentAnnulationRequest::class, 'rent_id');
    }
}