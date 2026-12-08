<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(Request $req)
    {
        $validate = Validator($req->all(), [
            "first_name" => "required|string",
            "last_name" => "required|string",
            "email" => "required|email|unique:users,email",
            "phone" => "required|string|min:10|max:10",
            "password" => "required|min:8"
        ]);

        if ($validate->fails()) {
            return redirect()->route("register")->withErrors($validate->errors());
        }

        $newUser = User::create($validate->validated());

        if ($newUser) {
            Auth::login($newUser);

            Mail::to($newUser->email)->send(
                new WelcomeMail($newUser)
            );

            $req->session()->regenerate();
            return redirect()->route("index");
        } else {
            return back()->withErrors(["error" => "Internal server error"]);
        }
    }


    public function login(Request $req)
    {
        $validate = Validator($req->all(), [
            "email" => "required|email",
            "password" => "required|min:8"
        ]);

        if ($validate->fails()) {
            return redirect()->route("login")->withErrors($validate->errors());
        }

        if (Auth::attempt($req->all())) {
            $req->session()->regenerate();

            if (Auth::user()->role == "admin") return redirect()->route("admin.dashboard");

            return redirect()->route("index");
        } else {
            return back()->withErrors(["error" => "Invalid email or password"]);
        }
    }


    public function logout(Request $req)
    {
        Auth::logout();

        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect()->route("login");
    }
}
