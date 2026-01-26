<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentAnnulationRequest extends Model
{
    /** @use HasFactory<\Database\Factories\RentAnnulationRequestFactory> */
    use HasFactory;

    protected $fillable = [
        'rent_id',
        'manager_user_id',
        'requested_datetime',
        'description',
        'status',
        'decided_at',
    ];

    protected $casts = [
        'requested_datetime' => 'datetime',
        'decided_at' => 'datetime',
    ];

    public function rent()
    {
        return $this->belongsTo(Rent::class, 'rent_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }
}