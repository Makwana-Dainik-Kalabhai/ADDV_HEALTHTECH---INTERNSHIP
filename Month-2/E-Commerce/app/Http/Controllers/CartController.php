<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class CartController extends Controller
{
    //
    public function countItems()
    {
        return Cart::where("user_id", Auth::id())->count();
    }

    public function list()
    {
        return Cart::with([
            "product" => function ($query) {
                $query->with("category");
            }
        ])->where("user_id", Auth::id())->get();
    }

    public function addCart(Request $req)
    {
        $user_id = Auth::id();
        $product_id = $req->product_id;

        $add = Cart::firstOrCreate([
            "user_id" => $user_id,
            "product_id" => $product_id,
        ]);

        if ($add->save()) {
            return response()->json([
                "status" => true,
                "cartCount" => Cart::where("user_id", $user_id)->count("id")
            ]);
        } else {
            return response()->json([
                "status" => false,
                "message" => "Something went wrong"
            ]);
        }
    }


    public function updateCart(Request $req)
    {
        Cart::where("id", $req->cart_id)->update([
            "quantity" => $req->quantity
        ]);

        return $this->list();
    }

    public function deleteCart(Request $req)
    {
        Cart::find($req->cart_id)->delete();

        return $this->list();
    }


    public function clearCart()
    {
        $delete = Cart::where([
            "user_id" => Auth::id()
        ]);

        if ($delete->delete()) {
            return response()->json([
                "status" => true
            ]);
        } else {
            return response()->json([
                "status" => false
            ]);
        }
    }
}
