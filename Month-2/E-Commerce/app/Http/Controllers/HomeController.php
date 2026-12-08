<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class HomeController extends Controller
{
    //
    public function index()
    {
        if(Auth::check() && Auth::user()->role=="admin") return redirect()->route("admin.dashboard");
        
        return View("index", [
            "customers"=>User::all()->count(),
            "categories" => Category::withCount("products")->get(),
            "products"=>Product::with("category")->get()->unique("category_id")->take(4)
        ]);
    }
}
