<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'cin' => 'required|string|max:50|unique:users,cin',
            'phone_number' => 'required|string|max:50',
            'password' => 'required|string|min:8',
            'cin_image' => 'required|image|mimes:png,jpg,jpeg|max:4048',
            'selfie_image' => 'required|image|mimes:png,jpg,jpeg|max:4048',
        ]);

        // Store images in storage and path in db
        $cinImagePath = $request->file('cin_image')->store('users/cin', 'public');
        $selfieImagePath = $request->file('selfie_image')->store('users/selfie_image', 'public');

        $user = User::create([
            'name' => $validated['name'],
            'last_name' => $validated['last_name'],
            'cin' => $validated['cin'],
            'phone_number' => $validated['phone_number'],
            'cin_image' => $cinImagePath,
            'selfie_image' => $selfieImagePath,
            'status' => 'pending',
            'password' => Hash::make($validated['password']),
        ]);

        return new UserResource($user);
    }

    /**
     * Display the authenticated user's profile.
     */
    public function showAuthUser(Request $request)
    {
        return new UserResource($request->user());
    }

    /**
     * Update the authenticated user's profile.
     */
    public function updateAuthUser(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:100',
            'lastName' => 'sometimes|string|max:100',
            'phoneNumber' => 'sometimes|string|max:50',
            'password' => 'sometimes|string|min:8',
            'selfie_image' => 'sometimes|image|mimes:png,jpg,jpeg|max:4048',
        ]);

        $data = [];
        
        if (isset($validated['name'])) {
            $data['name'] = $validated['name'];
        }
        
        if (array_key_exists('lastName', $validated)) {
            $data['last_name'] = $validated['lastName'];
        }
        
        if (array_key_exists('phoneNumber', $validated)) {
            $data['phone_number'] = $validated['phoneNumber'];
        }
        
        if (isset($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Update selfie image
        if ($request->hasFile('selfie_image')) {
            if ($user->selfie_image) {
                Storage::disk('public')->delete($user->selfie_image);
            }

            $data['selfie_image'] = $request->file('selfie_image')
                ->store('users/selfie_image', 'public');
        }

        $user->update($data);

        return new UserResource($user->fresh());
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
            'name' => 'sometimes|string|max:100',
            'lastName' => 'sometimes|string|max:100',
            'phoneNumber' => 'sometimes|string|max:50',
            'password' => 'sometimes|string|min:8',
            'selfie_image' => 'sometimes|image|mimes:png,jpg,jpeg|max:4048',
        ]);

        $data = [];
        
        if (isset($validated['name'])) {
            $data['name'] = $validated['name'];
        }
        
        if (array_key_exists('lastName', $validated)) {
            $data['last_name'] = $validated['lastName'];
        }
        
        if (array_key_exists('phoneNumber', $validated)) {
            $data['phone_number'] = $validated['phoneNumber'];
        }
        
        if (isset($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Update selfie image
        if ($request->hasFile('selfie_image')) {
            if ($user->selfie_image) {
                Storage::disk('public')->delete($user->selfie_image);
            }

            $data['selfie_image'] = $request->file('selfie_image')
                ->store('users/selfie_image', 'public');
        }

        $user->update($data);

        return new UserResource($user->fresh());
    }

    /**
     * Remove the specified user.
     */
    public function destroy(User $user)
    {
        // Delete associated images
        if ($user->cin_image) {
            Storage::disk('public')->delete($user->cin_image);
        }
        
        if ($user->selfie_image) {
            Storage::disk('public')->delete($user->selfie_image);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }
}