<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserAddressController extends Controller
{
    //
    public function list()
    {
        return UserAddress::where("user_id", Auth::id())->get();
    }

    public function getOne(Request $req)
    {
        return UserAddress::find($req->address_id);
    }

    public function addOrUpdate(Request $req)
    {
        $validate = Validator($req->all(), [
            "full_name" => "required|min:5",
            "phone" => "required|min:10|max:10",
            "address" => "required|min:10|max:50",
            "city" => "required|min:5|max:20",
            "state" => "required|min:5|max:15",
            "pincode" => "required|min:6|max:6",
            "address_type" => "required|in:home,office"
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => false,
                "error" => $validate->errors()
            ]);
        }

        if (isset($req->address_id)) {
            UserAddress::find($req->address_id)->update([
                "user_id" => Auth::id(),
                "full_name" => $req->full_name,
                "phone" => $req->phone,
                "address" => $req->address,
                "city" => $req->city,
                "state" => $req->state,
                "pincode" => $req->pincode,
                "address_type" => $req->address_type
            ]);
            return response()->json([
                "status" => true,
                "addresses" => $this->list()
            ]);
        }

        $newAddress = UserAddress::firstOrCreate([
            "user_id" => Auth::id(),
            "full_name" => $req->full_name,
            "phone" => $req->phone,
            "address" => $req->address,
            "city" => $req->city,
            "state" => $req->state,
            "pincode" => $req->pincode,
            "address_type" => $req->address_type
        ]);

        if ($newAddress->save()) {
            return response()->json([
                "status" => true,
                "addresses" => $this->list()
            ]);
        }
    }
}
