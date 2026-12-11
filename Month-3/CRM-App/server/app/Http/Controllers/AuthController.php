<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function login(LoginRequest $req)
    {
        $validated = $req->validated();

        $user = User::where("email", $validated["email"])->first();

        if ($user && Hash::check($validated["password"], $user->password)) {
            $token = $user->createToken($validated["email"])->plainTextToken;

            return response()->json([
                "token" => $token,
                "message" => "Login successfully",
                "user" => $user
            ], 200);
        } else {
            return response()->json([
                "message" => "Invalid credentials"
            ], 404);
        }
    }


    public function logout(Request $req)
    {
        $req->user()->currentAccessToken()->delete();

        return response()->json([
            "message" => "User logout successfully"
        ], 200);
    }
}
