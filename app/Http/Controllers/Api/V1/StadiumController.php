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
        if ($request->has('owner') && $request->owner === 'yes') {
            $query->where('owner_user_id', 2); // id owner with auth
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
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'city' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'surfaceType' => 'nullable|string|max:255',
            'workingSchedule' => 'nullable|array',
        ]);

        if ($request->hasFile('images')) {
            $imagesPaths = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('stadiums', 'public');
                $imagesPaths[] = $path;
            }
            $validated['images'] = $imagesPaths;
        }

        $stadium = Stadium::create([
            'owner_user_id' => $validated['ownerUserId'],
            'name' => $validated['name'],
            'matricule' => $validated['matricule'],
            'number_players' => $validated['numberPlayers'],
            'price_per_hour' => $validated['pricePerHour'],
            'images' => $validated['images'] ?? null,
            'city' => $validated['city'] ?? null,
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
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'city' => 'nullable|string|max:255',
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
        if (array_key_exists('city', $validated)) $data['city'] = $validated['city'];
        if (array_key_exists('latitude', $validated)) $data['latitude'] = $validated['latitude'];
        if (array_key_exists('longitude', $validated)) $data['longitude'] = $validated['longitude'];
        if (array_key_exists('surfaceType', $validated)) $data['surface_type'] = $validated['surfaceType'];
        if (array_key_exists('workingSchedule', $validated)) $data['working_schedule'] = $validated['workingSchedule'];

        if ($request->hasFile('images')) {
            if ($stadium->images) {
                foreach ($stadium->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $imagesPaths = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('stadiums', 'public');
                $imagesPaths[] = $path;
            }
            $data['images'] = $imagesPaths;
        }
        $stadium->update($data);

        return new StadiumResource($stadium);
    }
    /**
     * Remove the specified stadium.
     */
    public function destroy(Stadium $stadium)
    {
        if ($stadium->images) {
            foreach ($stadium->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $stadium->delete();

        return response()->json(['message' => 'Stadium deleted successfully']);
    }
}