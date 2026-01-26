<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Rent;
use App\Models\StadiumManager;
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

        $validated = $request->validate(
            [
                'stadium_id' => 'required|exists:stadiums,id',
                'rent_datetime' => 'required|date|after_or_equal:now',
                'external_client_name' => 'nullable|string|max:150',
                'external_client_phone' => 'nullable|string|max:50',
            ],
            [
                'rent_datetime.after_or_equal' =>
                'You cannot create a rent in the past. Please choose a future date and time.',
            ]
        );

        // Check if this stadium is already rented at this datetime
        $rentExists = Rent::where('stadium_id', $validated['stadium_id'])
            ->where('rent_datetime', $validated['rent_datetime'])
            ->whereIn('status', ['pending', 'reserved'])
            ->exists();

        if ($rentExists) {
            return response()->json([
                'message' => 'This stadium is already reserved at the selected date and time.'
            ], 409);
        }

        // Default status
        $status = 'pending';

        // Manager auto-approval logic
        if ($user->role === 'manager') {
            $managesStadium = $user->stadiumManager()
                ->where('stadium_id', $validated['stadium_id'])
                ->exists();

            if ($managesStadium) {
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
     * Client updates their rent (date only, before approval)
     */
    public function updateByClient(Request $request, Rent $rent)
    {
        $user = $request->user();

        if ($rent->client_user_id !== $user->id) {
            return response()->json(['message' => 'Not your rent'], 403);
        }

        if ($rent->status !== 'pending') {
            return response()->json([
                'message' => 'You can only update a pending rent'
            ], 409);
        }

        $validated = $request->validate([
            'rent_datetime' => 'required|date|after_or_equal:now',
        ]);

        $rent->update([
            'rent_datetime' => $validated['rent_datetime'],
        ]);

        return response()->json($rent);
    }


    /**
     *  Manager updates rent status
     */
    public function updateStatusByManager(Request $request, Rent $rent)
    {
        $user = $request->user();

        // Must be the manager of this stadium
        $managesStadium = $user->stadiumManager()
            ->where('stadium_id', $rent->stadium_id)
            ->exists();

        if (!$managesStadium) {
            return response()->json(['message' => 'Not allowed'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:reserved,annulled',
        ]);

        $rent->update([
            'status' => $validated['status'],
        ]);

        return response()->json($rent);
    }



    /**
     * List rents for authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $sortBy = $request->get('sort_by', 'rent_datetime'); // rent_datetime, status, created_at
        $sortOrder = $request->get('sort_order', 'desc'); // asc, desc

        $query = Rent::with(['stadium', 'client', 'manager']);

        if ($user->role === 'client') {
            $query->where('client_user_id', $user->id);
        }

        if ($user->role === 'manager') {
            $managedStadiumIds = StadiumManager::where('user_id', $user->id)
                ->pluck('stadium_id');

            $query->whereIn('stadium_id', $managedStadiumIds);
        }

        // Apply sorting
        if ($sortBy === 'status') {
            // Sort by status with custom order: pending -> reserved -> played -> annulled -> no_show
            $query->orderByRaw("CASE 
            WHEN status = 'pending' THEN 1 
            WHEN status = 'reserved' THEN 2 
            WHEN status = 'played' THEN 3 
            WHEN status = 'annulled' THEN 4 
            WHEN status = 'no_show' THEN 5 
            ELSE 6 
        END " . ($sortOrder === 'desc' ? 'DESC' : 'ASC'))
                ->orderBy('rent_datetime', 'desc');
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        return response()->json(
            $query->paginate(10)
        );
    }
}
