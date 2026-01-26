<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Stadium;
use App\Models\StadiumManager;
use App\Models\Rent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OwnerDashboardController extends Controller
{
    /**
     * Get dashboard statistics for the owner
     */
    public function getDashboardStats()
    {
        $ownerId = Auth::user()->owner->user_id;
        $owner = Owner::findOrFail($ownerId);

        $stadiumIds = $owner->stadiums()->pluck('id');
        $stadiums = Stadium::whereIn('id', $stadiumIds)->get();

        // Total stadiums count
        $totalStadiums = $stadiums->count();

        // Stadiums open/closed status
        $openStadiums = $stadiums->filter(function ($stadium) {
            return $stadium->isOpen();
        })->count();

        $closedStadiums = $totalStadiums - $openStadiums;

        // Total managers
        $totalManagers = StadiumManager::whereIn('stadium_id', $stadiumIds)->count();

        // Today's bookings
        $today = Carbon::today();
        $todayBookings = Rent::whereIn('stadium_id', $stadiumIds)
            ->whereDate('rent_datetime', $today)
            ->count();

        // This week's bookings
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $weekBookings = Rent::whereIn('stadium_id', $stadiumIds)
            ->whereBetween('rent_datetime', [$startOfWeek, $endOfWeek])
            ->count();

        // Subscription status
        $subscriptionEnd = $owner->subscription_end;
        $daysUntilExpiry = $subscriptionEnd ? Carbon::now()->diffInDays($subscriptionEnd, false) : null;

        return response()->json([
            'stats' => [
                'total_stadiums' => $totalStadiums,
                'open_stadiums' => $openStadiums,
                'closed_stadiums' => $closedStadiums,
                'total_managers' => $totalManagers,
                'today_bookings' => $todayBookings,
                'week_bookings' => $weekBookings,
                'subscription_end' => $subscriptionEnd,
                'days_until_expiry' => $daysUntilExpiry,
            ]
        ]);
    }

    /**
     * Get stadiums with their current status and today's bookings
     */
    public function getStadiumsOverview()
    {
        $ownerId = Auth::user()->owner->user_id;

        $stadiums = Stadium::where('owner_user_id', $ownerId)
            ->with(['managers.user:id,name,last_name'])
            ->get();

        $today = Carbon::today();

        $stadiumsData = $stadiums->map(function ($stadium) use ($today) {
            $todayBookings = Rent::where('stadium_id', $stadium->id)
                ->whereDate('rent_datetime', $today)
                ->count();

            return [
                'id' => $stadium->id,
                'name' => $stadium->name,
                'city' => $stadium->city,
                'surface_type' => $stadium->surface_type,
                'is_open' => $stadium->isOpen(),
                'today_bookings' => $todayBookings,
                'price_per_hour' => $stadium->price_per_hour,
                'number_players' => $stadium->number_players,
                'managers' => $stadium->managers->map(function ($manager) {
                    return [
                        'id' => $manager->user->id,
                        'name' => $manager->user->name . ' ' . $manager->user->last_name,
                    ];
                }),
                'images' => $stadium->images,
            ];
        });

        return response()->json([
            'data' => $stadiumsData
        ]);
    }

    /**
     * Get recent bookings across all stadiums
     */
    public function getRecentBookings()
    {
        $ownerId = Auth::user()->owner->user_id;
        $owner = Owner::findOrFail($ownerId);
        $stadiumIds = $owner->stadiums()->pluck('id');

        $recentBookings = Rent::whereIn('stadium_id', $stadiumIds)
            ->with(['stadium:id,name', 'client:id,name,last_name', 'manager:id,name,last_name'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($rent) {
                return [
                    'id' => $rent->id,
                    'stadium_name' => $rent->stadium->name,
                    'client_name' => $rent->client 
                        ? $rent->client->name . ' ' . $rent->client->last_name 
                        : $rent->external_client_name,
                    'client_phone' => $rent->client 
                        ? $rent->client->phone_number 
                        : $rent->external_client_phone,
                    'manager_name' => $rent->manager 
                        ? $rent->manager->name . ' ' . $rent->manager->last_name 
                        : 'Not assigned',
                    'rent_datetime' => $rent->rent_datetime,
                    'status' => $rent->status,
                    'created_at' => $rent->created_at,
                ];
            });

        return response()->json([
            'data' => $recentBookings
        ]);
    }

    /**
     * Get upcoming bookings for next 7 days
     */
    public function getUpcomingBookings()
    {
        $ownerId = Auth::user()->owner->user_id;
        $owner = Owner::findOrFail($ownerId);
        $stadiumIds = $owner->stadiums()->pluck('id');

        $now = Carbon::now();
        $endDate = Carbon::now()->addDays(7);

        $upcomingBookings = Rent::whereIn('stadium_id', $stadiumIds)
            ->where('rent_datetime', '>=', $now)
            ->where('rent_datetime', '<=', $endDate)
            ->with(['stadium:id,name', 'client:id,name,last_name'])
            ->orderBy('rent_datetime', 'asc')
            ->get()
            ->map(function ($rent) {
                return [
                    'id' => $rent->id,
                    'stadium_name' => $rent->stadium->name,
                    'client_name' => $rent->client 
                        ? $rent->client->name . ' ' . $rent->client->last_name 
                        : $rent->external_client_name,
                    'rent_datetime' => $rent->rent_datetime,
                    'status' => $rent->status,
                ];
            });

        return response()->json([
            'data' => $upcomingBookings
        ]);
    }
}