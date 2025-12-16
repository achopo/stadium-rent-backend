<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManagerSession extends Model
{
    /** @use HasFactory<\Database\Factories\ManagerSessionFactory> */
    use HasFactory;

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class, 'stadium_id');
    }
}
