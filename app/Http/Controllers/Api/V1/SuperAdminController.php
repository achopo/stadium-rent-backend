<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
     /**
     * Update user status to (verify, block)
     */
    public function updateUserStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'status' => 'required|in:verified,blocked',
        ]);

        // Prevent useless update
        if ($user->status === $validated['status']) {
            return response()->json([
                'message' => 'User already has this status'
            ], 409);
        }

        $user->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'User status updated successfully',
            'user' => $user
        ]);
    }
}
