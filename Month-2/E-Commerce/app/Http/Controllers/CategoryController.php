<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class CategoryController extends Controller
{
    //
    public function list()
    {
        return Category::with("products")->get();
    }

    public function getCategories()
    {
        return View('categories', [
            "categories" => Category::orderBy("department")->get(),
            "products" => Product::with([
                "category" => function ($query) {
                    $query->orderBy("department");
                }
            ])->get()
        ]);
    }



    public function adminDisplayCategories()
    {
        return View("admin.categories", [
            "categories" => Category::withCount("products")->get()
        ]);
    }

    public function adminCategories()
    {
        return Category::withCount("products")->orderBy("name")->get();
    }


    public function adminApplyFilter(Request $req)
    {
        $search = $req->search;
        $sort = explode(",", $req->sort);

        return Category::withCount("products")
            ->where("name", "LIKE", "%$search%")
            ->orWhere("department", "LIKE", "%$search%")
            ->orWhere("slug", "LIKE", "%$search%")
            ->orderBy($sort[0], $sort[1])
            ->get();
    }

    public function adminEditCategory(Request $req, $id)
    {
        $validate = Validator::make($req->all(), [
            "department" => "required",
            "name" => "required|min:5",
            "slug" => "required|min:5",
            "description" => "required|min:10",
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validate->errors()
            ]);
        }

        $category = Category::findOrFail($id);
        $req["image"] = $image = $category->image;

        if ($req->hasFile("category_image")) {

            if (Storage::disk("public")->exists($image)) {
                Storage::disk("public")->delete($image);
            }

            $reqImage = $req->category_image;
            $imgName = $reqImage->getClientOriginalName();

            if (!Storage::disk("public")->exists("categories/$imgName")) {
                $reqImage->storeAs("categories", $imgName, "public");

                $image = "categories/$imgName";
            } else {
                return response()->json([
                    "status" => false,
                    "errors" => ["image" => "Image already exist"],
                ]);
            }
            $req["image"] = $image;
        } else {
            if (isset($req["category_image_url"]))
                $req["image"] = $req["category_image_url"];
        }


        $category->update($req->all());
        return response()->json([
            "status" => true,
            "message" => "Category details updated successfully",
            "category_image" => (str_contains($req["image"], "https://") ? $req["image"] : asset("storage/" . $req["image"]))
        ]);
    }


    public function adminAddCategory(Request $req)
    {
        $validate = Validator::make($req->all(), [
            "department" => "required",
            "name" => "required|min:5",
            "slug" => "required|min:5",
            "description" => "required|min:10",
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => false,
                "errors" => $validate->errors()
            ]);
        }


        if ($req->hasFile("category_image")) {
            $reqImage = $req->category_image;
            $imgName = $reqImage->getClientOriginalName();

            if (!Storage::disk("public")->exists("categories/$imgName")) {
                $reqImage->storeAs("categories", $imgName, "public");

                $image = "categories/$imgName";
            } else {
                return response()->json([
                    "status" => false,
                    "errors" => ["image" => "Image already exist"],
                ]);
            }
            $req["image"] = $image;
        } else {
            if (isset($req["category_image_url"]))
                $req["image"] = $req["category_image_url"];
        }

        $category = Category::create($req->all());

        if ($category->save()) {
            return redirect()->route("admin.category.editview", $category->id);
        }
    }


    public function adminDeleteCategory(Request $req)
    {
        $category = Category::findOrFail($req->category_id);
        $img = $category->image;

        if (!str_contains($img, "https://")) {
            if (Storage::disk("public")->exists($img))
                Storage::disk("public")->delete($img);
        }

        if ($category->delete()) {
            return response()->json([
                "status" => true,
                "message" => "Category deleted successfully"
            ]);
        }
    }
}
