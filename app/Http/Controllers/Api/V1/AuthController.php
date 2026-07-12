<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request) 
    {
        // validate credentials
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // check if user exists
        $user = User::where('email', $credentials['email'])->first();
        if(!$user){
            return ApiResponse::error('Invalid credentials',401);
        }

        // check if the user's password is ok
        if(!Hash::check($credentials['password'], $user->password)  ){
            return ApiResponse::error('Invalid credentials',401);
        }

        // generate access token
        return ApiResponse::success([
            'token' => $user
                    ->createToken($user->name, json_decode($user->abilities), now()->plus(minutes: 5))
                    ->plainTextToken,
        ]);

    }
}
