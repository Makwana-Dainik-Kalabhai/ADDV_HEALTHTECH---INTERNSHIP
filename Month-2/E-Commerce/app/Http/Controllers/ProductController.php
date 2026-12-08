<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class ProductController extends Controller
{
    //
    public function searchProduct(Request $req)
    {
        $search = $req->search;

        return Product::with(["category"])
            ->withExists(["wishlistUsers as is_wishlisted" => function ($query) {
                $query->where("users.id", Auth::id());
            }])
            ->whereHas("category", function ($query) use ($search) {
                $query->where("department", "LIKE", "%" . $search . "%")->orWhere("name", "LIKE", "%" . $search . "%");
            })
            ->orWhere("name", "LIKE", "%" . $search . "%")->get();
    }



    public function brandsList(Request $req)
    {
        $search = $req->search;

        if ($search == "")
            return Product::groupBy("brand")->get("brand");

        return Product::with(["category"])
            ->whereHas("category", function ($query) use ($search) {
                $query->where("department", "LIKE", "%" . $search . "%")->orWhere("name", "LIKE", "%" . $search . "%");
            })
            ->orWhere("name", "LIKE", "%" . $search . "%")->groupBy("brand")->get("brand");
    }

    public function list(Request $req)
    {
        if ($req->search == "")
            return Product::with('category')
                ->withExists([
                    'wishlistUsers as is_wishlisted' => function ($query) {
                        $query->where('users.id', Auth::id());
                    }
                ])
                ->withExists([
                    "cartUsers as cart_exist" => function ($query) {
                        $query->where("users.id", Auth::id());
                    }
                ])
                ->get();

        return $this->searchProduct($req);
    }



    public function executeBaseQuery(?string $search = "")
    {
        if (empty($search))
            return Product::with("category")->withExists([
                'wishlistUsers as is_wishlisted' => function ($query) {
                    $query->where('users.id', Auth::id());
                }
            ]);

        return Product::with(["category"])
            ->withExists(["wishlistUsers as is_wishlisted" => function ($query) {
                $query->where("users.id", Auth::id());
            }])
            ->where(function ($query) use ($search) {
                $query->whereHas("category", function ($q) use ($search) {
                    $q->where("department", "LIKE", "%" . $search . "%")->orWhere("name", "LIKE", "%" . $search . "%");
                })->orWhere("name", "LIKE", "%" . $search . "%");
            });
    }

    public function filterProducts(Request $req)
    {
        $category_id = $req->category_id;
        $minPrice = ((int)$req->minPrice > 0) ? (int)$req->minPrice : 0;
        $maxPrice = (int)$req->maxPrice;
        $brands = $req->brands;


        if (isset($brands) && sizeof($brands) > 0) {
            if ($category_id == "all") {
                if ($maxPrice != null || $maxPrice > 0)
                    return $this->executeBaseQuery($req->search)->whereBetween("discount_price", [$minPrice, $maxPrice])->whereIn("brand", $brands)->get();
                else
                    return $this->executeBaseQuery($req->search)->where("discount_price", ">", $minPrice)->whereIn("brand", $brands)->get();
            } else {
                if ($maxPrice != null || $maxPrice > 0)
                    return $this->executeBaseQuery($req->search)->where("category_id", $category_id)->whereBetween("discount_price", [$minPrice, $maxPrice])->whereIn("brand", $brands)->get();
                else
                    return $this->executeBaseQuery($req->search)->where("category_id", $category_id)->where("discount_price", ">", $minPrice)->whereIn("brand", $brands)->get();
            }
        } else {
            if ($category_id == "all") {
                if ($maxPrice != null || $maxPrice > 0)
                    return $this->executeBaseQuery($req->search)->whereBetween("discount_price", [$minPrice, $maxPrice])->get();
                else
                    return $this->executeBaseQuery($req->search)->where("discount_price", ">", $minPrice)->get();
            } else {
                if ($maxPrice != null || $maxPrice > 0)
                    return $this->executeBaseQuery($req->search)->where("category_id", $category_id)->whereBetween("discount_price", [$minPrice, $maxPrice])->get();
                else
                    return $this->executeBaseQuery($req->search)->where("category_id", $category_id)->where("discount_price", ">", $minPrice)->get();
            }
        }
    }



    public function sortProducts(Request $req)
    {
        if ($req->sort == "priceLtH")
            return $this->executeBaseQuery($req->search)->orderBy("discount_price")->get();

        else if ($req->sort == "priceHtL")
            return $this->executeBaseQuery($req->search)->orderByDesc("discount_price")->get();
        else
            return $this->executeBaseQuery($req->search)->orderByDesc($req->sort)->get();
    }




    public function productDetails(int $id)
    {
        $product = Product::with("category")->find($id);

        return View("product-details", [
            "product" => $product,
            "relatedProducts" => Product::with("category")->where("category_id", $product["category_id"])->whereNot("id", $id)->orderByDesc("created_at")->limit(4)->get()
        ]);
    }








    public function adminDisplayAllProducts()
    {
        return View("admin.products", [
            "categories" => Category::all(),
            "products" => Product::with("category")->orderByDesc("created_at")->get()
        ]);
    }
    public function adminAllProducts()
    {
        return Product::with("category")->orderByDesc("created_at")->get();
    }



    public function matchFilter($stock, $sort, &$products)
    {
        $sort = explode(",", $sort);

        if ($stock == "")
            $products = $products->orderBy($sort[0], $sort[1]);
        else {
            $stock = explode(",", $stock);

            if (is_numeric($stock[0]))
                $products = $products->whereBetween("stock", [$stock[0], $stock[1]])->orderBy($sort[0], $sort[1]);
            else
                $products = $products->where("stock", $stock[0], $stock[1])->orderBy($sort[0], $sort[1]);
        }
    }

    public function adminApplyFilter(Request $req)
    {
        $q = $req->search;
        $category = $req->category;
        $stock = $req->stock;
        $sort = $req->sort;


        $products = Product::with("category")->where(function ($query) use ($q) {
            $query->where("name", "LIKE", "%$q%")
                ->orWhere("id", $q)
                ->orWhereHas("category", function ($que) use ($q) {
                    $que->where("name", "LIKE", "%$q%");
                });
        });

        if ($category != "") {
            $products = Product::with("category")->where("category_id", $category)->where(function ($query) use ($q) {
                $query->where("id", $q)
                    ->orWhere("name", "LIKE", "%$q%")
                    ->orWhereHas("category", function ($que) use ($q) {
                        $que->where("name", "LIKE", "%$q%");
                    });
            });
        }

        $this->matchFilter($stock, $sort, $products);

        return $products->get();
    }


    public function adminRemoveProductsImg(Request $req)
    {
        $product = Product::findOrFail($req->id);
        $main_image = $product->image;
        $product_images = json_decode($product->product_images);

        $new_product_images = [];

        foreach ($product_images as $ind => $img) {
            if ($ind == $req->index) {
                if (Storage::disk("public")->exists($img)) {
                    Storage::disk("public")->delete($img);
                }
                if ($main_image == $img) {
                    if (isset($product_images[$ind + 1]))
                        $main_image = $product_images[$ind + 1];
                    else
                        $main_image = $product_images[$ind - 1];
                } else if ($main_image == "") $main_image = $img;
            } else
                array_push($new_product_images, $img);
        }

        if ($product->update(["image" => $main_image, "product_images" => $new_product_images])) {
            return response()->json([
                "status" => true,
                "message" => "Product image removed succesfully",
            ]);
        }
    }

    public function adminEditProduct($id, Request $req)
    {
        $req["discount_price"] = $req->price - (($req->price * $req->discount) / 100);

        $validate = Validator($req->all(), [
            "name" => "required|min:5",
            "slug" => "required|min:5",
            "category_id" => "required|integer|min:1",
            "description" => "required|min:30",
            "discount_price" => "required|lte:price",
            "price" => "required|min:1|gte:discount_price",
            "brand" => "required|string"
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validate->errors()
            ]);
        }

        $product = Product::findOrFail($id);

        $product_images = json_decode($product->product_images);

        if ($req->hasFile("product_images")) {
            foreach ($req->file("product_images") as $img) {
                $imgName = $img->getClientOriginalName();


                if (!Storage::disk("public")->exists("products/$imgName")) {
                    $img->storeAs("products", $imgName, "public");

                    array_push($product_images, "products/$imgName");
                } else {
                    return response()->json([
                        "status" => false,
                        "errors" => ["product_image" => "Image already exist"],
                    ]);
                }
            }
        } else {
            array_push($product_images, $req["product_image"]);
        }

        if ($product->image == "") $req["image"] = $product_images[0];

        foreach ($product_images as $ind => $img) {
            if ($req->main_image == $ind)
                $req["image"] = $img;
        }
        $req["product_images"] = $product_images;

        if ($product) {
            $product->update($req->all());

            return response()->json([
                "status" => true,
                "message" => "Product details updated successfully",
                "product_images" => $product_images,
                "product_id" => $id,
                "main_image" => $product->image
            ]);
        }
    }



    public function adminAddProduct(Request $req)
    {
        $req["discount_price"] = $req->price - (($req->price * $req->discount) / 100);

        $validate = Validator::make($req->all(), [
            "name" => "required|min:5",
            "slug" => "required|min:5",
            "category_id" => "required|integer|min:1",
            "description" => "required|min:30",
            "discount_price" => "required|numeric|lte:price",
            "price" => "required|numeric|gte:discount_price",
            "brand" => "required|string"
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validate->errors()
            ]);
        }

        $product_images = [];

        if ($req->hasFile("product_images")) {
            foreach ($req->file("product_images") as $img) {
                $imgName = $img->getClientOriginalName();

                if (!Storage::disk("public")->exists("products/$imgName")) {
                    $img->storeAs("products", $imgName, "public");
                }
                array_push($product_images, "products/$imgName");
            }
        } else {
            array_push($product_images, $req["product_image"]);
        }
        $req["image"] = $product_images[0];
        $req["product_images"] = json_encode($product_images);

        $product = Product::create($req->all());

        if ($product->save()) {
            return response()->json([
                "status" => true,
                "route" => route('admin.product.editview', $product->id)
            ]);
        }
    }

    public function adminDeleteProduct(Request $req)
    {
        $product = Product::findOrFail($req->product_id);
        $product_images = json_decode($product->product_images);

        if ($product_images) {
            foreach ($product_images as $img) {
                if (Storage::disk("public")->exists($img))
                    Storage::disk("public")->delete($img);
            }
        }

        if ($product->delete())
            return response()->json([
                "status" => true,
                "message" => "Product deleted successfully"
            ]);
        else
            return response()->json([
                "status" => false,
                "message" => "Something went wrong. Please! try again later"
            ]);
    }
}
