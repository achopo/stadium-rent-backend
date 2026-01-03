<?php

namespace App\Models;

use Carbon\Carbon;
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
        'city',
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

    public function isOpen()
    {
        $now = Carbon::now();
        $day = strtolower($now->format('l')); // Convert to lowercase: "monday"

        // Check today's schedule
        if (isset($this->working_schedule[$day])) {
            $todaySchedule = $this->working_schedule[$day];

            // If from or to is null, the stadium is closed today
            if ($todaySchedule['from'] === null || $todaySchedule['to'] === null) {
                // Continue to check yesterday's schedule for overnight cases
            } else {
                $from = Carbon::createFromFormat('H:i', $todaySchedule['from']);
                $to = Carbon::createFromFormat('H:i', $todaySchedule['to']);

                // Normal hours (e.g., 08:00 - 23:00)
                if ($from->lessThan($to)) {
                    if ($now->between($from, $to)) {
                        return true;
                    }
                }

                // Overnight hours (e.g., 20:00 - 02:00)
                if ($from->greaterThan($to)) {
                    if ($now->greaterThanOrEqualTo($from)) {
                        return true;
                    }
                }
            }
        }

        // Check if we're in the early hours of yesterday's overnight shift
        $yesterday = strtolower($now->copy()->subDay()->format('l'));

        if (isset($this->working_schedule[$yesterday])) {
            $yesterdaySchedule = $this->working_schedule[$yesterday];

            if ($yesterdaySchedule['from'] !== null && $yesterdaySchedule['to'] !== null) {
                $from = Carbon::createFromFormat('H:i', $yesterdaySchedule['from']);
                $to = Carbon::createFromFormat('H:i', $yesterdaySchedule['to']);

                // Only check if it was an overnight shift
                if ($from->greaterThan($to)) {
                    if ($now->lessThanOrEqualTo($to)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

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
