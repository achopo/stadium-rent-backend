<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\StadiumResource;
use App\Models\Stadium;
use App\Filters\V1\StadiumFilter;
use Carbon\Carbon;
use Illuminate\Http\Request;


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

        $day = strtolower(Carbon::parse($date)->format('l'));

        $scheudle = $stadium->working_schedule;


        $start = (int) explode(':', $scheudle[$day]['from'])[0];
        $end = (int) explode(':', $scheudle[$day]['to'])[0];


        $hours = [];
        for ($hour = $start; $hour <= $end; $hour++) {
            $hours[] = $hour;
        }

        $rents = $stadium->rents()
            ->whereDate('rent_datetime', $date)
            ->whereIn('status', ['reserved', 'pending'])
            ->get()
            ->toArray();
            
        $bookedHours = [];
        foreach ($rents as $rent) {
            $bookedHours[] = (int) Carbon::parse($rent['rent_datetime'])->format('H');
        }

        $availableHours = array_values(array_diff($hours, $bookedHours));

        if (Carbon::parse($date)->isToday()) {
            $currentHour = Carbon::now('Africa/Casablanca')->hour;
            $availableHours = array_values(array_filter($availableHours, fn($h) => $h > $currentHour));
        }

        return response()->json([
            'date' => $date,
            'available_slots' => $availableHours
        ]);
    }
    /**
     * Store a newly created stadium.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ownerUserId' => 'required|exists:owners,user_id',
            'name' => 'required|string|max:255',
            'matricule' => 'required|string|max:255|unique:stadiums',
            'numberPlayers' => 'required|integer|min:1',
            'pricePerHour' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'surfaceType' => 'nullable|string|max:255',
            'workingSchedule' => 'nullable|array',
        ]);

        $stadium = Stadium::create([
            'owner_user_id' => $validated['ownerUserId'],
            'name' => $validated['name'],
            'matricule' => $validated['matricule'],
            'number_players' => $validated['numberPlayers'],
            'price_per_hour' => $validated['pricePerHour'],
            'images' => $validated['images'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'surface_type' => $validated['surfaceType'] ?? null,
            'working_schedule' => $validated['workingSchedule'] ?? null,
        ]);

        return new StadiumResource($stadium);
    }

    /**
     * Display the specified stadium.
     */
    public function show(Stadium $stadium)
    {
        return new StadiumResource($stadium);
    }

    /**
     * Update the specified stadium.
     */
    public function update(Request $request, Stadium $stadium)
    {
        $validated = $request->validate([
            'ownerUserId' => 'sometimes|exists:owners,user_id',
            'name' => 'sometimes|string|max:255',
            'matricule' => 'sometimes|string|max:255|unique:stadiums,matricule,' . $stadium->id,
            'numberPlayers' => 'sometimes|integer|min:1',
            'pricePerHour' => 'sometimes|numeric|min:0',
            'images' => 'nullable|array',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'surfaceType' => 'nullable|string|max:255',
            'workingSchedule' => 'nullable|array',
        ]);

        $data = [];
        if (isset($validated['ownerUserId'])) $data['owner_user_id'] = $validated['ownerUserId'];
        if (isset($validated['name'])) $data['name'] = $validated['name'];
        if (isset($validated['matricule'])) $data['matricule'] = $validated['matricule'];
        if (isset($validated['numberPlayers'])) $data['number_players'] = $validated['numberPlayers'];
        if (isset($validated['pricePerHour'])) $data['price_per_hour'] = $validated['pricePerHour'];
        if (array_key_exists('images', $validated)) $data['images'] = $validated['images'];
        if (array_key_exists('latitude', $validated)) $data['latitude'] = $validated['latitude'];
        if (array_key_exists('longitude', $validated)) $data['longitude'] = $validated['longitude'];
        if (array_key_exists('surfaceType', $validated)) $data['surface_type'] = $validated['surfaceType'];
        if (array_key_exists('workingSchedule', $validated)) $data['working_schedule'] = $validated['workingSchedule'];

        $stadium->update($data);

        return new StadiumResource($stadium);
    }

    /**
     * Remove the specified stadium.
     */
    public function destroy(Stadium $stadium)
    {
        $stadium->delete();

        return response()->json(['message' => 'Stadium deleted successfully']);
    }
}
