<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserAddressController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix("products")->group(function () {
    Route::post("/search", [ProductController::class, "searchProduct"])->name("products.search");
});

Route::middleware("web")->prefix("/products")->group(function () {
    Route::get("/brands", [ProductController::class, "brandsList"])->name("brands.list");

    Route::get("/list", [ProductController::class, "list"])->name("products.list");
    Route::post("/filter", [ProductController::class, "filterProducts"])->name("products.filter");
    Route::post("/sort", [ProductController::class, "sortProducts"])->name("products.sort");
});

Route::prefix("/categories")->group(function () {
    Route::get("/list", [CategoryController::class, "list"])->name("categories.list");
});


// ****************************** Admin Panel *******************************
Route::middleware(AdminMiddleware::class)->middleware("web")->prefix("/admin")->name("admin.")->group(function () {

    Route::prefix("/products")->group(function () {
        Route::get("/all-products", [ProductController::class, "adminAllProducts"])->name("allproducts");


        Route::get('/filter', [ProductController::class, "adminApplyFilter"])->name("products.filter");


        Route::post("/images", [ProductController::class, "adminRemoveProductsImg"])->name("product.edit.image");

        Route::post("/edit/{id}", [ProductController::class, "adminEditProduct"])->name("product.edit");
        Route::post("/product/add", [ProductController::class, "adminAddProduct"])->name("product.add");
        Route::delete("/product/delete", [ProductController::class, "adminDeleteProduct"])->name("product.delete");
    });

    Route::prefix("/categories")->group(function () {
        Route::get("/all-categories", [CategoryController::class, "adminCategories"])->name("categories");

        Route::get('/filter', [CategoryController::class, "adminApplyFilter"])->name("categories.filter");

        Route::post("/edit/{id}", [CategoryController::class, "adminEditCategory"])->name("category.edit");
        Route::post("/category/add", [CategoryController::class, "adminAddCategory"])->name("category.add");
        Route::delete("/category/delete", [CategoryController::class, "adminDeleteCategory"])->name("category.delete");
    });


    Route::prefix("/orders")->group(function () {
        Route::get("/", [OrderController::class, "adminAllOrders"])->name("orders");

        Route::get("/status-filter", [OrderController::class, "statusWiseFilter"])->name("orders.statusfilter");
        Route::get("/filter", [OrderController::class, "adminFilterOrders"])->name("orders.filter");
        Route::post("/update-status", [OrderController::class, "adminUpdateOrderStatus"])->name("orders.updatestatus");
        Route::post("/cancel/{id}", [OrderController::class, "adminCancelOrder"])->name("orders.cancel");
    });
});
