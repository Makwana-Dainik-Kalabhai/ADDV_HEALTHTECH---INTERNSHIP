<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    //
    public function list()
    {
        return View("user.orders", ["orders" => Order::with("orderItems")->with("payment")->where("user_id", Auth::id())->orderByDesc("created_at")->get()]);
    }


    public function adminDisplayOrders()
    {
        $orders = Order::all();
        return view("admin.orders", [
            "total_orders" => $orders->count(),
            "revenue" => $orders->sum("total_amount"),
            "placed" => $orders->where("order_status", "placed")->count(),
            "processing" => $orders->where("order_status", "processing")->count(),
            "shipped" => $orders->where("order_status", "shipped")->count(),
            "delivered" => $orders->where("order_status", "delivered")->count(),
            "cancelled" => $orders->where("order_status", "cancelled")->count(),
        ]);
    }

    public function adminAllOrders()
    {
        return Order::with("user")->with([
            "orderItems" => function ($query) {
                $query->with("product");
            }
        ])->with("payment")->orderByDesc("created_at")->get();
    }

    public function statusWiseFilter(Request $req)
    {
        $status = $req->status;

        if ($status != '')
            return Order::with("user")->with([
                "orderItems" => function ($query) {
                    $query->with("product");
                }
            ])->with("payment")->where("order_status", $status)->orderByDesc("created_at")->get();

        return Order::with("user")->with([
            "orderItems" => function ($query) {
                $query->with("product");
            }
        ])->with("payment")->orderByDesc("created_at")->get();
    }

    public function adminFilterOrders(Request $req)
    {
        $search = $req->search;
        $from_date = $req->from_date;
        $to_date = $req->to_date;
        $sort = explode(",", $req->sort);

        $order = Order::with(["user", "orderItems.product"])
            ->where(function ($query) use ($search) {
                $query->where("order_number", "LIKE", "%$search%")
                    ->orWhereHas("user", function ($userQuery) use ($search) {
                        $userQuery->whereAny(["first_name", "last_name", "email", "phone"], "LIKE", "%$search%");
                    });
            });


        if ($from_date != "" && $to_date == "")
            $order->where("created_at", ">", $from_date);
        else if ($from_date == "" && $to_date != "")
            $order->where("created_at", "<", $to_date);
        else if ($from_date != "" && $to_date != "")
            $order->whereBetween("created_at", [$from_date, $to_date]);

        return $order->orderBy($sort[0], $sort[1])->get();
    }

    public function adminUpdateOrderStatus(Request $req)
    {
        $status = $req->order_status;
        $id = $req->order_id;

        $order = Order::findOrFail($id);
        $order->update([
            "order_status" => $status
        ]);

        return response()->json([
            "status" => true,
            "message" => "Order status updated successfully"
        ]);
    }

    public function adminCancelOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->update(["order_status" => "cancelled"]);

        return response()->json([
            "status" => true,
            "message" => "Order cancelled successfully"
        ]);
    }
}
