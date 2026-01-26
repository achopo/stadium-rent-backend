<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\OwnerStadiumResource;
use App\Http\Resources\V1\StadiumResource;
use App\Models\Owner;
use App\Models\Stadium;
use App\Models\StadiumManager;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OwnerStadiumController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = Auth::user()->owner->user_id;

        $stadiums = Stadium::where('owner_user_id', $ownerId)
            ->with(['managers.user:id,name,last_name'])
            ->paginate();

        return OwnerStadiumResource::collection($stadiums);
    }

    public function AddManagerStadium(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'stadium_id' => 'required|exists:stadiums,id',
        ]);

        $stadium = Stadium::findOrFail($validated['stadium_id']);
        if ($stadium->owner_user_id !== Auth::user()->owner->user_id) {
            return response()->json([
                'message' => 'Unauthorized. You do not own this stadium.'
            ], 403);
        }

        $exists = StadiumManager::where('user_id', $validated['user_id'])
            ->where('stadium_id', $validated['stadium_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Manager already assigned to this stadium'
            ], 422);
        }

        $user = User::find($validated['user_id']);

        if ($user->status !== 'verified') {
            return response()->json([
                'message' => 'User must be verified to be a manager'
            ], 422);
        }

        $data = StadiumManager::create([
            'user_id' => $validated['user_id'],
            'stadium_id' => $validated['stadium_id'],
        ]);

        return response()->json([
            'message' => 'Manager added successfully',
            'data' => $data
        ], 201);
    }

    public function removeManagerStadium(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'stadium_id' => 'required|exists:stadiums,id',
        ]);

        $stadium = Stadium::findOrFail($validated['stadium_id']);

        if ($stadium->owner_user_id !== Auth::user()->owner->user_id) {
            return response()->json([
                'message' => 'Unauthorized. You do not own this stadium.'
            ], 403);
        }

        $stadiumManager = StadiumManager::where('user_id', $validated['user_id'])
            ->where('stadium_id', $validated['stadium_id'])
            ->first();

        if (!$stadiumManager) {
            return response()->json([
                'message' => 'Manager is not assigned to this stadium'
            ], 404);
        }

        $stadiumManager->delete();

        return response()->json([
            'message' => 'Manager unassigned successfully'
        ], 200);
    }

    public function getUsers(Request $request)
    {
        $request->validate([
            'search' => 'required|string|min:3',
            'search_type' => 'required|in:cin,phone_number'
        ]);

        $ownerId = Auth::user()->owner->user_id;
        $owner = Owner::findOrFail($ownerId);

        $stadiumIds = $owner->stadiums()->pluck('id');

        $managerUserIds = StadiumManager::whereIn('stadium_id', $stadiumIds)
            ->pluck('user_id');

        $ownerUserIds = Owner::pluck('user_id');

        $searchValue = $request->search;
        $searchType = $request->search_type;

        $user = User::where('status', 'verified')
            ->whereNotIn('id', $managerUserIds)
            ->whereNotIn('id', $ownerUserIds)
            ->where('id', '!=', 1)
            ->where($searchType, $searchValue)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No user found with this ' . ($searchType === 'cin' ? 'CIN' : 'phone number')
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    public function getManagers()
    {
        $ownerId = Auth::user()->owner->user_id;
        $owner = Owner::findOrFail($ownerId);

        $stadiumIds = $owner->stadiums()->pluck('id');

        $managers = StadiumManager::whereIn('stadium_id', $stadiumIds)
            ->with(['user:id,name,last_name,cin,phone_number', 'stadium:id,name'])
            ->get();

        return response()->json([
            'data' => $managers
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'matricule' => 'required|string|max:255|unique:stadiums',
            'numberPlayers' => 'required|integer|min:1',
            'pricePerHour' => 'required|numeric|min:0',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'city' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'surfaceType' => 'required|string|in:grass,ground',
            'workingSchedule' => 'required|array',
            'workingSchedule.*' => 'required|array',
            'workingSchedule.*.from' => 'required|date_format:H:i',
            'workingSchedule.*.to' => 'required|date_format:H:i|after:workingSchedule.*.from',
        ]);

        $imagesPaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('stadiums', 'public');
                $imagesPaths[] = $path;
            }
        }

        $stadium = Stadium::create([
            'owner_user_id' => Auth::user()->owner->user_id,
            'name' => $validated['name'],
            'matricule' => $validated['matricule'],
            'number_players' => $validated['numberPlayers'],
            'price_per_hour' => $validated['pricePerHour'],
            'images' => $imagesPaths,
            'city' => $validated['city'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'surface_type' => $validated['surfaceType'],
            'working_schedule' => $validated['workingSchedule'],
        ]);

        return response()->json([
            'message' => 'Stadium created successfully',
            'data' => new StadiumResource($stadium)
        ], 201);
    }

    public function checkMatricule(Request $request)
    {
        $data = $request->validate([
            'matricule' => 'required|string|max:100',
            'id' => 'nullable|integer'
        ]);

        $matricule = $data['matricule'];
        $stadiumId = $data['id'] ?? null;

        $query = Stadium::where('matricule', $matricule);

        if ($stadiumId) {
            $query->where('id', '!=', $stadiumId);
        }

        $exists = $query->exists();

        return response()->json([
            'available' => !$exists,
        ], 200);
    }

    public function show(Stadium $stadium)
    {
        if ($stadium->owner_user_id !== Auth::user()->owner->user_id) {
            return response()->json([
                'message' => 'Unauthorized. You do not own this stadium.'
            ], 403);
        }

        return new StadiumResource($stadium);
    }

    public function update(Request $request, Stadium $stadium)
    {
        if ($stadium->owner_user_id !== Auth::user()->owner->user_id) {
            return response()->json([
                'message' => 'Unauthorized. You do not own this stadium.'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'matricule' => 'sometimes|string|max:255|unique:stadiums,matricule,' . $stadium->id,
            'numberPlayers' => 'sometimes|integer|min:1',
            'pricePerHour' => 'sometimes|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'city' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'surfaceType' => 'nullable|string|in:grass,ground',
            'workingSchedule' => 'nullable|array',
            'workingSchedule.*' => 'nullable|array',
            'workingSchedule.*.from' => 'nullable|date_format:H:i',
            'workingSchedule.*.to' => 'nullable|date_format:H:i',
        ]);

        $data = [];

        if (isset($validated['name'])) $data['name'] = $validated['name'];
        if (isset($validated['matricule'])) $data['matricule'] = $validated['matricule'];
        if (isset($validated['numberPlayers'])) $data['number_players'] = $validated['numberPlayers'];
        if (isset($validated['pricePerHour'])) $data['price_per_hour'] = $validated['pricePerHour'];
        if (array_key_exists('city', $validated)) $data['city'] = $validated['city'];
        if (array_key_exists('latitude', $validated)) $data['latitude'] = $validated['latitude'];
        if (array_key_exists('longitude', $validated)) $data['longitude'] = $validated['longitude'];
        if (array_key_exists('surfaceType', $validated)) $data['surface_type'] = $validated['surfaceType'];
        if (array_key_exists('workingSchedule', $validated)) $data['working_schedule'] = $validated['workingSchedule'];

        if ($request->hasFile('images')) {
            if ($stadium->images) {
                foreach ($stadium->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $imagesPaths = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('stadiums', 'public');
                $imagesPaths[] = $path;
            }
            $data['images'] = $imagesPaths;
        }

        $stadium->update($data);

        return response()->json([
            'message' => 'Stadium updated successfully',
            'data' => new StadiumResource($stadium)
        ], 200);
    }

    public function destroy(Stadium $stadium)
    {
        if ($stadium->owner_user_id !== Auth::user()->owner->user_id) {
            return response()->json([
                'message' => 'Unauthorized. You do not own this stadium.'
            ], 403);
        }

        if ($stadium->images) {
            foreach ($stadium->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $stadium->delete();

        return response()->json(['message' => 'Stadium deleted successfully']);
    }
}