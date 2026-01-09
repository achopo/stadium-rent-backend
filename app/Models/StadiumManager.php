<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StadiumManager extends Model
{
    /** @use HasFactory<\Database\Factories\StadiumManagerFactory> */
    use HasFactory;

    protected $fillable = ['user_id','stadium_id'];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function stadium()
    {
        return $this->belongsTo(Stadium::class, 'stadium_id');
    }
}
