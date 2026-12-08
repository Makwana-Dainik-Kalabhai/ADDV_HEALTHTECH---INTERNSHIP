{{-- resources/views/admin/products/edit.blade.php
     Needs: $product (with category + images relations), $categories --}}
@extends('admin.layout')

@section('title', 'Edit Product')

@section('styles')
@vite(['resources/css/admin/edit-product.css'])
@endsection

@section('main-content')
<form class="edit-product-form" enctype="multipart/form-data">
    @csrf

    <!-- Heading -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="/admin" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/products" class="text-decoration-none">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0">Edit Product <small class="fs-6 fw-normal text-secondary">ID #{{ data_get($product, 'id') }}</small></h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="/product-details/{{ data_get($product, 'id') }}" target="_blank" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-eye"></i> View in store</a>
            <a href="/admin/products" class="btn-vk btn-light-vk btn-sm-vk">Cancel</a>
            <button type="submit" class="btn-vk btn-primary-vk btn-sm-vk"><i class="bi bi-check2-circle"></i> Save Changes</button>
        </div>
    </div>


    <div class="row g-4">

        <!-- ================= Left column ================= -->
        <div class="col-xl-8">

            <!-- Basic information -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 form-section-title"><i class="bi bi-info-circle"></i> Basic Information</h2>

                    <div class="row g-3">
                        <div class="col-6">
                            <label for="name" class="form-label fw-semibold small">Product name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control form-control-lg"
                                value="{{ old('name', data_get($product, 'name')) }}" maxlength="150" />
                            <div class="invalid-feedback error name-error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="slug" class="form-label fw-semibold small">Slug</label>

                            <input type="text" id="slug" name="slug" class="form-control"
                                value="{{ old('slug', data_get($product, 'slug')) }}" maxlength="100" placeholder="e.g. nova">
                            <div class="invalid-feedback error slug-error"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="brand" class="form-label fw-semibold small">Brand</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-award"></i></span>
                                <input type="text" id="brand" name="brand" class="form-control"
                                    value="{{ old('brand', data_get($product, 'brand')) }}" maxlength="100" placeholder="e.g. Nova">
                                <div class="invalid-feedback error brand-error"></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" class="form-select" required>
                                <option value="">Select a category</option>
                                @foreach($categories as $category)
                                <option value="{{ data_get($category, 'id') }}"
                                    {{ (string) old('category_id', data_get($product, 'category_id')) === (string) data_get($category, 'id') ? 'selected' : '' }}>
                                    {{ data_get($category, 'name') }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold small">Description</label>
                            <textarea id="description" name="description" rows="6" class="form-control"
                                placeholder="Describe the product, its key features and what's in the box">{{ old('description', data_get($product, 'description')) }}</textarea>
                            <div class="invalid-feedback error description-error"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing & stock -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 form-section-title"><i class="bi bi-currency-rupee"></i> Pricing &amp; Stock</h2>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="price" class="form-label fw-semibold small">Price (MRP) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">₹</span>
                                <input type="number" id="price" name="price" class="form-control"
                                    value="{{ old('price', data_get($product, "price")) }}" min="0" step="0.01" required>
                                <div class="invalid-feedback error price-error"></div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="discount" class="form-label fw-semibold small">Discount</label>
                            <div class="input-group">
                                <input type="number" id="discount" name="discount" class="form-control"
                                    value="{{ old('discount', data_get($product, 'discount', 0)) }}" min="0" max="100" step="0.01">
                                <span class="input-group-text bg-light">%</span>
                                <div class="invalid-feedback error discount-error"></div>
                            </div>
                            <div class="form-text">Enter a value from 0 to 100.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="stock" class="form-label fw-semibold small">Stock quantity <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-boxes"></i></span>
                                <input type="number" id="stock" name="stock" class="form-control"
                                    value="{{ old('stock', data_get($product, 'stock', 0)) }}" min="0" step="1" required>
                                <div class="invalid-feedback error stock-error"></div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="price-note">
                                <i class="bi bi-tag"></i>
                                Current selling price: <strong>₹{{ number_format($product->discount_price, 2) }}</strong>
                                <span class="text-secondary">(calculated from price and discount when you save)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Right column ================= -->
        <div class="col-xl-4">

            <!-- Images -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 form-section-title"><i class="bi bi-images"></i> Product Images</h2>

                    @if(sizeof(json_decode($product->product_images)) > 0)

                    <p class="small text-secondary mb-3">Choose the main image, or tick <strong> </strong> to delete an image when you save.</p>
                    <div class="row g-2 mb-3 product-images">
                        @foreach(json_decode($product->product_images) as $ind=>$img)
                        <div class="col-6 removed-img-{{ $ind }}">
                            <div class="img-tile">
                                <div class="img-box">
                                    @if(!str_contains($img, "https://"))
                                    <img src="{{ asset("storage/".$img) }}" alt="Product image {{ $loop->iteration }}" loading="lazy" />
                                    @else
                                    <img src="{{ $img }}" alt="Product image {{ $loop->iteration }}" loading="lazy" />
                                    @endif
                                </div>
                                <div class="img-actions">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="main_image" id="primary-{{ $ind }}" value="{{ $ind }}"
                                            {{ ($img==$product->image) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="primary-{{ $ind }}">Main</label>
                                    </div>
                                    <label class="remove-label small remove-img" data-id="{{ $product->id }}" data-index="{{ $ind }}" for="remove-{{ $ind }}"><i class="bi bi-x-circle"></i> Remove</label>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="alert alert-light border small mb-3"><i class="bi bi-info-circle"></i> No images yet. Add some below.</div>
                    @endif

                    <label for="product_images" class="upload-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <strong>Add more images</strong>
                        <span class="small text-secondary">Select one or many (JPG, PNG, WEBP · max 2 MB each)</span>
                    </label>
                    <input type="file" id="product_images" name="product_images[]" multiple accept="image/*" class="form-control mt-2" />
                    <div class="invalid-feedback d-block error product_image-error"></div>


                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input image-switch"
                                    type="checkbox"
                                    role="switch"
                                    id="status"
                                    name="status">

                                <label class="form-check-label" for="status">
                                    Or enter third party url of the image directly
                                </label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="product_image" class="form-label fw-semibold small">product_image</label>

                            <input disabled type="text" id="product_image" name="product_image" class="form-control"
                                value="{{ old('product_image') }}" maxlength="100" placeholder="https://">
                            <div class="invalid-feedback error product_image-error"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-md-4 d-grid gap-2">
                    <button type="submit" class="btn-vk btn-primary-vk w-100 py-3"><i class="bi bi-check2-circle"></i> Save Changes</button>
                    <a href="/admin/products" class="btn-vk btn-light-vk w-100">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection



@section("script")
<script>
    $(document).ready(function() {

        $(".image-switch").click(function() {
            if ($(this).prop("checked")) {
                $("[name='product_image']").attr("disabled", false);
                $("[name='product_images[]']").attr("disabled", true);
            } else {
                $("[name='product_image']").attr("disabled", true);
                $("[name='product_images[]']").attr("disabled", false);
            }
        });

        $(".remove-img").click(async function() {
            let id = $(this).attr("data-id");
            let index = $(this).attr("data-index");

            await $.ajax({
                url: "{{ route('admin.product.edit.image')}}",
                method: "POST",
                data: {
                    id,
                    index
                },
                success: function(res) {
                    if (res && res.status) {
                        $(`.removed-img-${index}`).remove();
                    }
                }
            });
        });

        $(".edit-product-form").submit(async function(e) {
            e.preventDefault();

            let form = new FormData(this);

            await $.ajax({
                url: "{{ route('admin.product.edit', request('id')) }}",
                method: "POST",
                data: form,
                contentType: false,
                processData: false,
                success: function(res) {
                    $(".error").text("");
                    if (res.status) {
                        showToast(res.message, "success");

                        $(".product-images").empty();

                        (res.product_images).map((ele, ind) => {
                            $(".product-images").append(`
                            <div class="col-6 removed-img-${ind}">
                            <div class="img-tile">
                                <div class="img-box">
                                    ${(ele.includes("https://"))?
                                    `<img src="${ele}" alt="Product image" loading="lazy" />`
                                    :
                                    `<img src="http://localhost:8000/storage/${ele}" alt="Product image" loading="lazy" />`}
                                </div>
                                <div class="img-actions">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input" type="radio" name="main_image" id="primary-${ind}" value="${ind}" ${(res.main_image==ele)?"checked":""}>
                                        <label class="form-check-label small" for="primary-${ind}">Main</label>
                                    </div>
                                    <label class="remove-label small remove-img" data-id="${res.product_id}" data-index="${ind}" for="remove-${ind}"><i class="bi bi-x-circle"></i> Remove</label>
                                </div>
                            </div>
                        </div>
                        `);
                        });
                    } else {
                        Object.entries(res.errors).map((ele) => {
                            $(`.${ele[0]}-error`).text(ele[1]);

                            $(`input[name='${ele[0]}']`).addClass("is-invalid");
                        });
                    }
                },
                error: function(xhr, status, error) {
                    showToast(error, "danger");
                }
            });
        });
    });
</script>
@endsection