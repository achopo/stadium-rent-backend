<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Rent;
use Illuminate\Http\Request;

class RentController extends Controller
{
    /**
     * Create a new rent "reservation"
     * Client or Manager
     */
    public function store(Request $request)
{
    $user = $request->user();

    $validated = $request->validate([
        'stadium_id' => 'required|exists:stadiums,id',
        'rent_datetime' => 'required|date',
        'external_client_name' => 'nullable|string|max:150',
        'external_client_phone' => 'nullable|string|max:50',
    ]);

    /* status by default is pending*/
    $status = 'pending';

    // If the user is a manager, check if they manage this stadium
    if ($user->role === 'manager') {
        $managesStadium = $user->stadiumManager()->where('stadium_id', $validated['stadium_id'])->exists();

        if ($managesStadium) {
            /* if the condition is meet the status will be reserved because 
            manager of this stadium has the right to approve a rent automatically */
            $status = 'reserved';
        }
    }

    $rent = Rent::create([
        'stadium_id' => $validated['stadium_id'],
        'rent_datetime' => $validated['rent_datetime'],
        'client_user_id' => $user->role === 'client' ? $user->id : null,
        'manager_user_id' => $user->role === 'manager' ? $user->id : null,
        'external_client_name' => $validated['external_client_name'] ?? null,
        'external_client_phone' => $validated['external_client_phone'] ?? null,
        'status' => $status,
    ]);

    return response()->json($rent, 201);
}

    /**
     * List rents for authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();

        /* here the rent will be searched based in staduim,client and manager*/
        $query = Rent::with(['stadium', 'client', 'manager']);

        if ($user->role === 'client') {
            $query->where('client_user_id', $user->id);
        }

        if ($user->role === 'manager') {
            $query->where('manager_user_id', $user->id);
        }

        return response()->json(
            $query->orderBy('rent_datetime')->paginate(10)
        );
    }
}
