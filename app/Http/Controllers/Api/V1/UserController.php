<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        return UserResource::collection(User::paginate());
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'lastName' => 'nullable|string|max:255',
            'cin' => 'nullable|string|max:255',
            'phoneNumber' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'last_name' => $validated['lastName'] ?? null,
            'cin' => $validated['cin'] ?? null,
            'phone_number' => $validated['phoneNumber'] ?? null,
            'status' => $validated['status'] ?? null,
            'password' => $validated['password'],
        ]);

        return new UserResource($user);
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        return new UserResource($user);
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'lastName' => 'nullable|string|max:255',
            'cin' => 'nullable|string|max:255',
            'phoneNumber' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'password' => 'sometimes|string|min:8',
        ]);

        $data = [];
        if (isset($validated['name'])) $data['name'] = $validated['name'];
        if (array_key_exists('lastName', $validated)) $data['last_name'] = $validated['lastName'];
        if (array_key_exists('cin', $validated)) $data['cin'] = $validated['cin'];
        if (array_key_exists('phoneNumber', $validated)) $data['phone_number'] = $validated['phoneNumber'];
        if (array_key_exists('status', $validated)) $data['status'] = $validated['status'];
        if (isset($validated['password'])) $data['password'] = $validated['password'];

        $user->update($data);

        return new UserResource($user);
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}
