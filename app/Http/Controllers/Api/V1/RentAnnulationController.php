<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Rent;
use App\Models\RentAnnulationRequest;
use App\Models\StadiumManager;
use Illuminate\Http\Request;

class RentAnnulationController extends Controller
{
    /**
     * Request rent cancellation
     */
    public function request(Request $request, Rent $rent)
    {
        $user = $request->user();

        // Only client can request cancellation
        if ($user->role !== 'client') {
            return response()->json(['message' => 'Only clients can request cancellation'], 403);
        }

        // Client can request only for their own rent
        if ($rent->client_user_id !== $user->id) {
            return response()->json(['message' => 'Not your rent'], 403);
        }

        // Can only cancel pending or reserved rents
        if (!in_array($rent->status, ['pending', 'reserved'])) {
            return response()->json(['message' => 'Cannot cancel this reservation'], 409);
        }

        // Prevent multiple pending requests
        if ($rent->annulationRequests()->where('status', 'pending')->exists()) {
            return response()->json(['message' => 'Pending request already exists'], 409);
        }

        $validated = $request->validate([
            'description' => 'required|string|min:10',
        ], [
            'description.min' => 'Please provide a detailed reason (at least 10 characters)'
        ]);

        // Find the manager who manages this stadium
        $stadiumManager = StadiumManager::where('stadium_id', $rent->stadium_id)->first();

        if (!$stadiumManager) {
            return response()->json(['message' => 'No manager found for this stadium'], 500);
        }

        $requestModel = RentAnnulationRequest::create([
            'rent_id' => $rent->id,
            'manager_user_id' => $stadiumManager->user_id, // Manager who will decide
            'requested_datetime' => now(),
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        return response()->json($requestModel, 201);
    }

    /**
     * Approve or reject the cancellation (Manager only)
     */
    public function decide(Request $request, RentAnnulationRequest $annulation)
    {
        $user = $request->user();
        $rent = $annulation->rent;

        // Only manager or super admin can decide
        if (!in_array($user->role, ['manager', 'super_admin'])) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Manager must manage this stadium
        if ($user->role === 'manager') {
            $managesStadium = StadiumManager::where('user_id', $user->id)
                ->where('stadium_id', $rent->stadium_id)
                ->exists();

            if (!$managesStadium) {
                return response()->json(['message' => 'You do not manage this stadium'], 403);
            }
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        // Prevent double decision
        if ($annulation->status !== 'pending') {
            return response()->json(['message' => 'This request is already decided'], 409);
        }

        $annulation->update([
            'status' => $validated['status'],
            'decided_at' => now(),
        ]);

        // If approved, cancel the rent
        if ($validated['status'] === 'approved') {
            $rent->update(['status' => 'annulled']);
        }

        return response()->json($annulation->load('rent'));
    }

    /**
     * Get cancellation requests for the authenticated user
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'client') {
            // Get cancellation requests for client's rents
            $requests = RentAnnulationRequest::with(['rent.stadium', 'manager'])
                ->whereHas('rent', function ($query) use ($user) {
                    $query->where('client_user_id', $user->id);
                })
                ->latest('requested_datetime')
                ->paginate(10);
        } elseif ($user->role === 'manager') {
            // Get cancellation requests for manager's stadiums
            $requests = RentAnnulationRequest::with(['rent.stadium', 'rent.client'])
                ->where('manager_user_id', $user->id)
                ->latest('requested_datetime')
                ->paginate(10);
        } else {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json($requests);
    }
}
