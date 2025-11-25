<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Location;
use App\Models\User;

use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
   public function updateLocation(Request $request)
    {
        $data = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0'
        ]);

        $user = $request->user();

        try {
            // Redis-এ location store (৫ মিনিট TTL)
            $locationData = [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'speed' => $data['speed'] ?? 0,
                'last_update' => now()->toISOString()
            ];

            Redis::setex(
                "user_location:{$user->id}",
                300, // ৫ মিনিট
                json_encode($locationData)
            );

            // Queue-এ location save করার জন্য
            \App\Jobs\SaveLocationJob::dispatch($locationData);

            return response()->json([
                'status' => 'success',
                'message' => 'Location updated successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Location update error: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update location'
            ], 500);
        }
    }

    public function getActiveUsers(Request $request)
    {
        try {
            $keys = Redis::keys('user_location:*');
            $activeUsers = [];

            foreach ($keys as $key) {
                $locationData = json_decode(Redis::get($key), true);
                if ($locationData) {
                    $activeUsers[] = $locationData;
                }
            }

            return response()->json([
                'status' => 'success',
                'data' => $activeUsers,
                'count' => count($activeUsers)
            ]);

        } catch (\Exception $e) {
            Log::error('Get active users error: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch active users'
            ], 500);
        }
    }

    public function getUserHistory(Request $request, $userId)
    {
        $locations = Location::where('user_id', $userId)
            ->orderBy('recorded_at', 'desc')
            ->limit(100)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $locations
        ]);
    }
}
