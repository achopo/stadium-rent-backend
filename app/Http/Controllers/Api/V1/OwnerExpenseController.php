<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\OwnerExpenseResource;
use App\Models\OwnerExpense;
use Illuminate\Http\Request;

class OwnerExpenseController extends Controller
{
    /**
     * Display a listing of owner expenses.
     */
    public function index(Request $request)
    {
        $includeOwner = $request->query('includeOwner');
        $includeStadium = $request->query('includeStadium');

        $query = OwnerExpense::query();

        if ($includeOwner) {
            $query->with('owner');
        }

        if ($includeStadium) {
            $query->with('stadium');
        }

        return OwnerExpenseResource::collection($query->paginate());
    }

    /**
     * Store a newly created owner expense.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ownerUserId' => 'required|exists:owners,user_id',
            'stadiumId' => 'required|exists:stadiums,id',
        ]);

        $expense = OwnerExpense::create([
            'owner_user_id' => $validated['ownerUserId'],
            'stadium_id' => $validated['stadiumId'],
        ]);

        return new OwnerExpenseResource($expense);
    }

    /**
     * Display the specified owner expense.
     */
    public function show(Request $request, OwnerExpense $ownerExpense)
    {
        $includeOwner = $request->query('includeOwner');
        $includeStadium = $request->query('includeStadium');

        if ($includeOwner) {
            $ownerExpense->load('owner');
        }

        if ($includeStadium) {
            $ownerExpense->load('stadium');
        }

        return new OwnerExpenseResource($ownerExpense);
    }

    /**
     * Update the specified owner expense.
     */
    public function update(Request $request, OwnerExpense $ownerExpense)
    {
        $validated = $request->validate([
            'ownerUserId' => 'sometimes|exists:owners,user_id',
            'stadiumId' => 'sometimes|exists:stadiums,id',
        ]);

        $data = [];
        if (isset($validated['ownerUserId'])) $data['owner_user_id'] = $validated['ownerUserId'];
        if (isset($validated['stadiumId'])) $data['stadium_id'] = $validated['stadiumId'];

        $ownerExpense->update($data);

        return new OwnerExpenseResource($ownerExpense);
    }

    /**
     * Remove the specified owner expense.
     */
    public function destroy(OwnerExpense $ownerExpense)
    {
        $ownerExpense->delete();

        return response()->json(['message' => 'Owner expense deleted successfully']);
    }
}
