<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Rent;
use App\Models\RentAnnulationRequest;
use Illuminate\Http\Request;

class RentAnnulationController extends Controller
{
    /**
     * Manager requests rent cancellation
     */
    public function request(Request $request, Rent $rent)
    {
        $user = $request->user();

        if ($user->role !== 'manager') {
            return response()->json(['message' => 'Only managers can request cancellation'], 403);
        }

        if ($rent->manager_user_id !== $user->id) {
            return response()->json(['message' => 'Not your rent'], 403);
        }

        if ($rent->annulationRequests()->where('status', 'pending')->exists()) {
            return response()->json(['message' => 'Pending request already exists'], 409);
        }

        $validated = $request->validate([
            'description' => 'required|string',
        ]);

        $requestModel = RentAnnulationRequest::create([
            'rent_id' => $rent->id,
            'manager_user_id' => $user->id,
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

    // Only the manager of this rent or super admin can decide
    if ($user->role !== 'manager' && $user->role !== 'super_admin') {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    // If manager, ensure they are the owner of this rent
    if ($user->role === 'manager' && $rent->manager_user_id !== $user->id) {
        return response()->json(['message' => 'Not your rent to review'], 403);
    }

    $validated = $request->validate([
        'status' => 'required|in:approved,rejected',
    ]);

    $annulation->update([
        'status' => $validated['status'],
        'decided_at' => now(),
    ]);

    // If approved, mark rent as annulled
    if ($validated['status'] === 'approved') {
        $rent->update(['status' => 'annulled']);
    }

    return response()->json($annulation);
}

}
