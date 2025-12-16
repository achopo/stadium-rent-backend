<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerPayment extends Model
{
    /** @use HasFactory<\Database\Factories\OwnerPaymentFactory> */
    use HasFactory;

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_user_id', 'user_id');
    }
}
