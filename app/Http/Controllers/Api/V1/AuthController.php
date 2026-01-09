<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'phone_number' => 'required|string',
            'password' => 'required|string',
        ]);

         $user = User::where('phone_number', $validated['phone_number'])->first();

         if (! $user || ! Hash::check($validated['password'], $user->password)){
            return response()->json([
                'message' => 'invalid credentials !'
            ],401);
         }

         if ($user->status !== 'verified') {
             return response()->json([
                'verified' => false,
                'message' => 'Account not verified',
            ], 403);
         }

         $user->tokens()->delete(); // delete old token if existed 
         $token = $user->createToken('api-token')->plainTextToken;
         return response()->json([
            'token' => $token,
            'user' => new UserResource($user)
         ],201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
                return response()->json([
            'message' => 'Logged out successfully',
        ],200);
    }
}
