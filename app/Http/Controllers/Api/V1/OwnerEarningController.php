<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\OwnerEarningResource;
use App\Models\OwnerEarning;
use Illuminate\Http\Request;

class OwnerEarningController extends Controller
{
    /**
     * Display a listing of owner earnings.
     */
    public function index(Request $request)
    {
        $includeOwner = $request->query('includeOwner');
        $includeStadium = $request->query('includeStadium');

        $query = OwnerEarning::query();

        if ($includeOwner) {
            $query->with('owner');
        }

        if ($includeStadium) {
            $query->with('stadium');
        }

        return OwnerEarningResource::collection($query->paginate());
    }

    /**
     * Store a newly created owner earning.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ownerUserId' => 'required|exists:owners,user_id',
            'stadiumId' => 'required|exists:stadiums,id',
        ]);

        $earning = OwnerEarning::create([
            'owner_user_id' => $validated['ownerUserId'],
            'stadium_id' => $validated['stadiumId'],
        ]);

        return new OwnerEarningResource($earning);
    }

    /**
     * Display the specified owner earning.
     */
    public function show(Request $request, OwnerEarning $ownerEarning)
    {
        $includeOwner = $request->query('includeOwner');
        $includeStadium = $request->query('includeStadium');

        if ($includeOwner) {
            $ownerEarning->load('owner');
        }

        if ($includeStadium) {
            $ownerEarning->load('stadium');
        }

        return new OwnerEarningResource($ownerEarning);
    }

    /**
     * Update the specified owner earning.
     */
    public function update(Request $request, OwnerEarning $ownerEarning)
    {
        $validated = $request->validate([
            'ownerUserId' => 'sometimes|exists:owners,user_id',
            'stadiumId' => 'sometimes|exists:stadiums,id',
        ]);

        $data = [];
        if (isset($validated['ownerUserId'])) $data['owner_user_id'] = $validated['ownerUserId'];
        if (isset($validated['stadiumId'])) $data['stadium_id'] = $validated['stadiumId'];

        $ownerEarning->update($data);

        return new OwnerEarningResource($ownerEarning);
    }

    /**
     * Remove the specified owner earning.
     */
    public function destroy(OwnerEarning $ownerEarning)
    {
        $ownerEarning->delete();

        return response()->json(['message' => 'Owner earning deleted successfully']);
    }
}
