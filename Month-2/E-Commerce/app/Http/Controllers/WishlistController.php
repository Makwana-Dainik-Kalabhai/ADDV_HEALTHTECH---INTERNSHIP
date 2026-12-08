<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    //
    public function countItems()
    {
        return Wishlist::where("user_id", Auth::id())->count();
    }

    public function list()
    {
        return User::find(Auth::id())->wishlist()->with("category")->get();
    }

    public function updateWishlist(Request $req)
    {
        $user_id = Auth::id();
        $product_id = $req->product_id;

        $exist = Wishlist::where([
            "user_id" => (int)$user_id,
            "product_id" => (int)$product_id
        ])->first();

        if ($exist) {
            $exist->delete();
        } else {
            Wishlist::create([
                "user_id" => (int)$user_id,
                "product_id" => (int)$product_id
            ]);
        }

        return response()->json([
            "status" => true,
            "wishlistCount" => Wishlist::where("user_id", Auth::id())->count("id")
        ]);
    }




    public function updateWishlistCart(Request $req)
    {
        $user_id = Auth::id();
        $product_id = $req->product_id;

        $exist = Wishlist::where([
            "user_id" => (int)$user_id,
            "product_id" => (int)$product_id
        ])->first();

        if (!$exist) {
            Wishlist::create([
                "user_id" => (int)$user_id,
                "product_id" => (int)$product_id
            ]);
        }

        $cart = Cart::where([
            "user_id" => Auth::id(),
            "product_id" => $req->product_id
        ]);

        if ($cart->delete()) return response()->json([
            "status" => true,
            "wishlistCount" => Wishlist::where("user_id", Auth::id())->count("id"),
            "cart" => Cart::with([
                "product" => function ($query) {
                    $query->with("category");
                }
            ])->get()
        ]);
        else {
            return response()->json([
                "status" => false,
                "wishlistCount" => Wishlist::where("user_id", Auth::id())->count("id"),
                "cart" => Cart::with([
                    "product" => function ($query) {
                        $query->with("category");
                    }
                ])->get()
            ]);
        }
    }


    public function clearWishlist()
    {
        $delete = Wishlist::where("user_id", Auth::id());

        if ($delete->delete()) return response([
            "status" => true,
            "message" => "Wishlist cleared successfully"
        ]);

        return response([
            "status" => false,
            "message" => "Internal server error"
        ]);
    }
}
