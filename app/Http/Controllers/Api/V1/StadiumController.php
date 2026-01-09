<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\StadiumResource;
use App\Models\Stadium;
use App\Filters\V1\StadiumFilter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StadiumController extends Controller
{
    /**
     * Display a listing of stadiums.
     */
    public function index(Request $request)
    {
        $filter = new StadiumFilter();
        $filterItems = $filter->transform($request);

        $query = Stadium::query();

        if (count($filterItems) > 0) {
            $query->where($filterItems);
        }
        return StadiumResource::collection($query->paginate());
    }


    public function availability(Stadium $stadium, Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today'
        ]);

        $date = $validated['date'];
        $day  = strtolower(Carbon::parse($date)->format('l'));

        $schedule = $stadium->working_schedule;

        if (!isset($schedule[$day])) {
            return response()->json([
                'date' => $date,
                'available_slots' => []
            ]);
        }

        $start = Carbon::createFromFormat('H:i', $schedule[$day]['from'])->hour;
        $end   = Carbon::createFromFormat('H:i', $schedule[$day]['to'])->hour;

        $hours = range($start, $end);

        $rents = $stadium->rents()
            ->whereDate('rent_datetime', $date)
            ->whereIn('status', ['reserved', 'pending'])
            ->get();

        $bookedHours = [];

        foreach ($rents as $rent) {
            $startHour = Carbon::parse($rent->rent_datetime)->hour;
            $duration  = $rent->duration ?? 1;

            for ($i = 0; $i < $duration; $i++) {
                $bookedHours[] = $startHour + $i;
            }
        }

        $availableHours = array_values(array_diff($hours, $bookedHours));

        $today = Carbon::now('Africa/Casablanca')->toDateString();
        if ($date === $today) {
            $currentHour = Carbon::now('Africa/Casablanca')->hour;
            $availableHours = array_values(
                array_filter($availableHours, fn($h) => $h > $currentHour)
            );
        }

        return response()->json([
            'date' => $date,
            'available_slots' => $availableHours
        ]);
    }

   

    

    /**
     * Display the specified stadium.
     */
    public function show(Stadium $stadium)
    {
        return new StadiumResource($stadium);
    }

    
  
    
}
