<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\OwnerResource;
use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * Display a listing of owners.
     */
    public function index(Request $request)
    {
        $includeUser = $request->query('includeUser');
        $includeStadiums = $request->query('includeStadiums');

        $query = Owner::query();

        if ($includeUser) {
            $query->with('user');
        }

        if ($includeStadiums) {
            $query->with('stadiums');
        }

        return OwnerResource::collection($query->paginate());
    }

    /**
     * Store a newly created owner.
     * note that this store method will be accessible only by the super admin
     */


    public function store(Request $request)
{
    $validated = $request->validate([
        'userId' => 'required|exists:users,id|unique:owners,user_id',
        'numberStadiums' => 'nullable|integer|min:0',
        'subscriptionEnd' => 'nullable|date',
    ]);

    $owner = Owner::create([
        'user_id' => $validated['userId'],
        'number_stadiums' => $validated['numberStadiums'] ?? 0,
        'subscription_end' => $validated['subscriptionEnd'] ?? null,
        'added_by_super_admin' => $request->user()->id, //secure (only the superadmin id will be stored here)
    ]);

    return new OwnerResource($owner);
}


    /**
     * Display the specified owner.
     */
    public function show(Request $request, Owner $owner)
    {
        $includeUser = $request->query('includeUser');
        $includeStadiums = $request->query('includeStadiums');

        if ($includeUser) {
            $owner->load('user');
        }

        if ($includeStadiums) {
            $owner->load('stadiums');
        }

        return new OwnerResource($owner);
    }

    /**
     * Update the specified owner.
     */

     public function update(Request $request, Owner $owner)
{
    $validated = $request->validate([
        'numberStadiums' => 'sometimes|integer|min:0',
        'subscriptionEnd' => 'nullable|date',
    ]);

    $data = [];

    if (isset($validated['numberStadiums'])) {
        $data['number_stadiums'] = $validated['numberStadiums'];
    }

    if (array_key_exists('subscriptionEnd', $validated)) {
        $data['subscription_end'] = $validated['subscriptionEnd'];
    }

    // OPTIONAL: update audit info
    $data['added_by_super_admin'] = $request->user()->id;

    $owner->update($data);

    return new OwnerResource($owner);
}


    /**
     * Remove the specified owner.
     */
    public function destroy(Owner $owner)
    {
        $owner->delete();

        return response()->json(['message' => 'Owner deleted successfully']);
    }
}
