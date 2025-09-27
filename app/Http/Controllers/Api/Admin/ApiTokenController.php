<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ApiTokenController extends Controller
{
    /**
     * Generate API token for authenticated admin user
     */
    public function generateToken(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user || $user->user_type !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Admin access required'
            ], 403);
        }
        
        // Delete existing tokens for this user to prevent token accumulation
        $user->tokens()->delete();
        
        // Create new token with all abilities
        $token = $user->createToken('admin-token', ['*'])->plainTextToken;
        
        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'user_type' => $user->user_type
            ]
        ]);
    }
}