<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    /** @use HasFactory<\Database\Factories\OwnerFactory> */
    use HasFactory;

    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'number_stadiums',
        'subscription_end',
        'added_by_super_admin',
    ];

    protected $casts = [
        'subscription_end' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function addedBySuperAdmin()
    {
        return $this->belongsTo(SuperAdmin::class, 'added_by_super_admin', 'user_id');
    }

    public function stadiums()
    {
        return $this->hasMany(Stadium::class, 'owner_user_id', 'user_id');
    }

    public function payments()
    {
        return $this->hasMany(OwnerPayment::class, 'owner_user_id', 'user_id');
    }

    public function earnings()
    {
        return $this->hasMany(OwnerEarning::class, 'owner_user_id', 'user_id');
    }

    public function expenses()
    {
        return $this->hasMany(OwnerExpense::class, 'owner_user_id', 'user_id');
    }
}
