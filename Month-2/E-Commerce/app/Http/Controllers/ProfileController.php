<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    //
    public function getProfile(int $id)
    {
        $user = User::find($id);

        if ($user) {
            return response()->json([
                "status" => true,
                "user" => $user
            ]);
        } else {
            return response()->json([
                "status" => false,
                "user" => "User not found"
            ]);
        }
    }


    public function updateProfile(Request $req,  int $id)
    {
        $user = $req->user();

        $validate = Validator($req->all(), [
            "profile_image" => "required|image|mimes:jpg,jpeg,png,webp|max:2048",
            "first_name" => "required|string",
            "last_name" => "required|string",
            "phone" => "required|string|min:10|max:10",
        ]);

        if ($validate->fails()) {
            return redirect()->route("profile")->withErrors($validate->errors());
        }

        if ($user->profile_image) {
            Storage::disk("public")->delete($user->profile_image);
        }
        $profile_image = $req->file("profile_image")->store("profile-images", "public");

        User::find($id)->update([
            "profile_image" => $profile_image,
            "first_name" => $req->first_name,
            "last_name" => $req->last_name,
            "email" => $user->email,
            "phone" => $req->phone,
        ]);

        return redirect()->route("profile")->with("success", "Profile updated successfully");
    }


    public function updatePassword(Request $req, int $id)
    {
        $validate = Validator($req->all(), [
            "current_password" => "required|string|min:8",
            "password" => "required|same:current_password"
        ]);

        if ($validate->fails()) return redirect()->route("profile")->withErrors($validate->errors());

        User::find($id)->update([
            "current_password" => $req->current_password,
            "password" => $req->password
        ]);

        return redirect()->route("profile")->with("success", "Password updated successfully");
    }
}
