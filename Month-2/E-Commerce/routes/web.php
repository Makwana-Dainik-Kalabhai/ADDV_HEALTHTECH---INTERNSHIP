<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserAddressController;
use App\Http\Controllers\WishlistController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;










// **************** User Routes *************************************
Route::prefix("/")->group(function () {
    Route::get("/", [HomeController::class, "index"])->name("index");

    Route::view("/shopping-assistance", "shopping-assistance")->name("shopping-assistant");

    Route::view("/shop", 'shop')->name("shop");
    Route::get("/categories", [CategoryController::class, "getCategories"])->name("categories");
    Route::view("/about", ".about");

    Route::get("/product-details/{id}", [ProductController::class, "productDetails"])->name("product-details");

    Route::middleware("guest")->group(function () {
        Route::view("/register", 'register')->name("register");
        Route::get("login", function () {
            return view('login');
        })->name("login");
    });

    Route::view("/contact", "contact");

    Route::post("/contact", [ContactController::class, "contact"]);
});


Route::prefix("/auth")->group(function () {
    Route::post("/register", [AuthController::class, "register"])->name("register");
    Route::post("/login", [AuthController::class, "login"])->name("login");
});

Route::middleware(["auth"])->group(function () {
    Route::get("/logout", [AuthController::class, "logout"])->name("logout");

    Route::prefix("/profile")->group(function () {
        Route::view("/", 'user.profile')->name("profile");
        Route::get("/{id}", [ProfileController::class, "getProfile"])->name("profile.get");
        Route::patch("/update/{id}", [ProfileController::class, "updateProfile"])->name("profile.update");
        Route::patch("/update/password/{id}", [ProfileController::class, "updatePassword"])->name("profile.update.password");

        Route::post("/addresses/get", [UserAddressController::class, "getOne"])->name("addresses.get");
        Route::get("/addresses/list", [UserAddressController::class, "list"])->name("addresses.list");
        Route::post("/addresses/add", [UserAddressController::class, "addOrUpdate"])->name("addresses.update");
        Route::post("/addresses/delete", [UserAddressController::class, "deleteOne"])->name("addresses.delete");
    });


    Route::prefix("/wishlist")->group(function () {
        Route::view("/", "user.wishlist");
        Route::get("/count", [WishlistController::class, "countItems"])->name("wishlist.count");
        Route::get("/list", [WishlistController::class, "list"])->name("wishlist.list");
        Route::post("/update", [WishlistController::class, "updateWishlist"])->name("wishlist.update");
        Route::post("/cart/update", [WishlistController::class, "updateWishlistCart"])->name("wishlist.cart.update");
        Route::get("/clear", [WishlistController::class, "clearWishlist"])->name("wishlist.clear");
    });


    Route::prefix("/cart")->group(function () {
        Route::view("/", "user.cart");
        Route::get("/list", [CartController::class, "list"])->name("cart.list");
        Route::get("/count", [CartController::class, "countItems"])->name("cart.count");
        Route::post("/add", [CartController::class, "addCart"])->name("cart.add");
        Route::post("/update", [CartController::class, "updateCart"])->name("cart.update");
        Route::post("/delete", [CartController::class, "deleteCart"])->name("cart.delete");
        Route::get("/clear", [CartController::class, "clearCart"])->name("cart.clear");
    });


    Route::prefix('payment')->group(function () {

        Route::post(
            '/create-order',
            [PaymentController::class, 'createOrder']
        )->name('payment.create');

        Route::post(
            '/verify',
            [PaymentController::class, 'verifyPayment']
        )->name('payment.verify');
    });


    Route::prefix("/orders")->group(function () {
        Route::get("/", [OrderController::class, "list"])->name("orders.list");
    });

    Route::get(
        '/order-success/{id}',
        function ($id) {

            $order = Order::where('id', $id)
                ->where('user_id', Auth::id())
                ->where('payment_status', 'paid')
                ->firstOrFail();

            return view('user.order-success', compact('order'));
        }
    )->name('order.success');
});























// ****************************** Admin Panel *******************************
Route::middleware(AdminMiddleware::class)->prefix("/admin")->group(function () {

    Route::get("/", function () {
        return view("admin.dashboard", [
            "total_revenue" => Order::sum("total_amount"),
            "total_orders" => Order::count(),
            "total_customers" => User::count(),
            "total_products" => Product::count(),
            "orders" => Order::orderByDesc("created_at")->get(),
            "products" => Product::whereBetween("stock", [1, 6])->get(),
            "new_customers" => User::orderByDesc("created_at")->get()
        ]);
    })->name("admin.dashboard");








    // Products routes
    Route::prefix("/products")->name("admin.")->group(function () {
        Route::get("/", [ProductController::class, "adminDisplayAllProducts"])->name("products");

        Route::get("/product-details/{id}", function ($id) {
            return view("admin.product.product-details", ["product" => Product::with("category")->findOrFail($id)]);
        })->name("product.details");

        Route::get("/{id}/edit", [ProductController::class, function ($id) {
            return view("admin.product.edit-product", ["categories" => Category::all(), "product" => Product::find($id)]);
        }])->name("product.editview");

        Route::get("/add", [ProductController::class, function () {
            return view("admin.product.add-product", ["categories" => Category::all()]);
        }])->name("product.add");
    });



    // Categories Routes
    Route::prefix("/categories")->name("admin.")->group(function () {
        Route::get("/", [CategoryController::class, "adminDisplayCategories"])->name("displaycategories");

        Route::get("/{id}/edit", [ProductController::class, function ($id) {
            return view("admin.category.edit-category", ["category" => Category::find($id)]);
        }])->name("category.editview");

        Route::get("/add", [ProductController::class, function () {
            return view("admin.category.add-category");
        }])->name("category.add");
    });

    Route::prefix("orders")->name("admin.")->group(function () {
        Route::get("/", [OrderController::class, "adminDisplayOrders"])->name("displayorders");

        Route::get("/order-details/{id}", function ($id) {
            return view("admin.orders.order-details", [
                "order" => Order::with("user")->with([
                    "orderItems" => function ($query) {
                        $query->with("product");
                    }
                ])->with("payment")->findOrFail($id)
            ]);
        })->name("order.details");
    });
});
