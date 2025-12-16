<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerEarning extends Model
{
    /** @use HasFactory<\Database\Factories\OwnerEarningFactory> */
    use HasFactory;

    public function owner()
    {
        return $this->belongsTo(Owner::class, 'owner_user_id', 'user_id');
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class, 'stadium_id');
    }
}
