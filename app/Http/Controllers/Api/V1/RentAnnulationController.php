<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Rent;
use App\Models\RentAnnulationRequest;
use Illuminate\Http\Request;

class RentAnnulationController extends Controller
{
    /**
     * requests rent cancellation
     */

     public function request(Request $request, Rent $rent)
{
    $user = $request->user();

    // Only client or manager can request annulation
    if (!in_array($user->role, ['client', 'manager'])) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    // Client can request only for his own rent
    if ($user->role === 'client' && $rent->client_user_id !== $user->id) {
        return response()->json(['message' => 'Not your rent'], 403);
    }

    // Manager can request only for rents he manages
    if ($user->role === 'manager' && $rent->manager_user_id !== $user->id) {
        return response()->json(['message' => 'Not your rent'], 403);
    }

    // Prevent multiple pending requests
    if ($rent->annulationRequests()->where('status', 'pending')->exists()) {
        return response()->json(['message' => 'Pending request already exists'], 409);
    }

    $validated = $request->validate([
        'description' => 'required|string',
    ]);

    $requestModel = RentAnnulationRequest::create([
        'rent_id' => $rent->id,
        'manager_user_id' => $rent->manager_user_id, // manager who will decide
        'requested_datetime' => now(),
        'description' => $validated['description'],
        'status' => 'pending',
    ]);

    return response()->json($requestModel, 201);
}


    /**
     * Approving or rejecting the cancellation
     */
    public function decide(Request $request, RentAnnulationRequest $annulation)
{
    $user = $request->user();
    $rent = $annulation->rent;

    // Only manager or super admin can decide
    if (!in_array($user->role, ['manager', 'super_admin'])) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    // Manager must be the one assigned to this rent
    if ($user->role === 'manager' && $rent->manager_user_id !== $user->id) {
        return response()->json(['message' => 'Not your rent to review'], 403);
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

    if ($validated['status'] === 'approved') {
        $rent->update(['status' => 'annulled']);
    }

    return response()->json($annulation);
}

}
