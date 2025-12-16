<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\RentResource;
use App\Models\Rent;
use Illuminate\Http\Request;

class RentController extends Controller
{
    /**
     * Display a listing of rents.
     */
    public function index(Request $request)
    {
        $includeStadium = $request->query('includeStadium');
        $includeClient = $request->query('includeClient');
        $includeManager = $request->query('includeManager');

        $query = Rent::query();

        if ($includeStadium) {
            $query->with('stadium');
        }

        if ($includeClient) {
            $query->with('client');
        }

        if ($includeManager) {
            $query->with('manager');
        }

        return RentResource::collection($query->paginate());
    }

    /**
     * Store a newly created rent.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'stadiumId' => 'required|exists:stadiums,id',
            'clientUserId' => 'required|exists:users,id',
            'managerUserId' => 'nullable|exists:users,id',
        ]);

        $rent = Rent::create([
            'stadium_id' => $validated['stadiumId'],
            'client_user_id' => $validated['clientUserId'],
            'manager_user_id' => $validated['managerUserId'] ?? null,
        ]);

        return new RentResource($rent);
    }

    /**
     * Display the specified rent.
     */
    public function show(Request $request, Rent $rent)
    {
        $includeStadium = $request->query('includeStadium');
        $includeClient = $request->query('includeClient');
        $includeManager = $request->query('includeManager');

        if ($includeStadium) {
            $rent->load('stadium');
        }

        if ($includeClient) {
            $rent->load('client');
        }

        if ($includeManager) {
            $rent->load('manager');
        }

        return new RentResource($rent);
    }

    /**
     * Update the specified rent.
     */
    public function update(Request $request, Rent $rent)
    {
        $validated = $request->validate([
            'stadiumId' => 'sometimes|exists:stadiums,id',
            'clientUserId' => 'sometimes|exists:users,id',
            'managerUserId' => 'nullable|exists:users,id',
        ]);

        $data = [];
        if (isset($validated['stadiumId'])) $data['stadium_id'] = $validated['stadiumId'];
        if (isset($validated['clientUserId'])) $data['client_user_id'] = $validated['clientUserId'];
        if (array_key_exists('managerUserId', $validated)) $data['manager_user_id'] = $validated['managerUserId'];

        $rent->update($data);

        return new RentResource($rent);
    }

    /**
     * Remove the specified rent.
     */
    public function destroy(Rent $rent)
    {
        $rent->delete();

        return response()->json(['message' => 'Rent deleted successfully']);
    }
}
