@extends('admin.layout')

@section('title', 'Add New Product')

@section('styles')
@vite(['resources/css/admin/edit-product.css'])
@endsection

@section('main-content')
<form class="add-product-form" enctype="multipart/form-data">
    @csrf

    <!-- Heading -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="/admin" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/products" class="text-decoration-none">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Add</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex flex-wrap gap-2">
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
                                value="{{ old('name') }}" maxlength="150" />
                            <div class="invalid-feedback error name-error"></div>
                        </div>
                        <div class="col-md-6">
                            <label for="slug" class="form-label fw-semibold small">Slug</label>

                            <input type="text" id="slug" name="slug" class="form-control"
                                value="{{ old('slug') }}" maxlength="100" placeholder="e.g. nova">
                            <div class="invalid-feedback error slug-error"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="brand" class="form-label fw-semibold small">Brand</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-award"></i></span>
                                <input type="text" id="brand" name="brand" class="form-control"
                                    value="{{ old('brand') }}" maxlength="100" placeholder="e.g. Nova">
                                <div class="invalid-feedback error brand-error"></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" class="form-select" required>
                                @foreach($categories as $category)
                                <option value="{{ data_get($category, 'id') }}"
                                    {{ (string) old('category_id', old('category_id')) === (string) data_get($category, 'id') ? 'selected' : '' }}>
                                    {{ data_get($category, 'name') }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold small">Description</label>
                            <textarea id="description" name="description" rows="6" class="form-control"
                                placeholder="Describe the product, its key features and what's in the box">{{ old('description') }}</textarea>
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
                                    value="{{ old('price') }}" min="0" step="0.01" required>
                                <div class="invalid-feedback error price-error"></div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="discount" class="form-label fw-semibold small">Discount</label>
                            <div class="input-group">
                                <input type="number" id="discount" name="discount" class="form-control"
                                    value="{{ old('discount') }}" min="0" max="100" step="0.01">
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
                                    value="{{ old('stock') }}" min="0" step="1" required>
                                <div class="invalid-feedback error stock-error"></div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="price-note">
                                <i class="bi bi-tag"></i>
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

                    <div class="alert alert-light border small mb-3"><i class="bi bi-info-circle"></i> No images yet. Add some below.</div>

                    <label for="product_images" class="upload-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <strong>Add more images</strong>
                        <span class="small text-secondary">Select one or many (JPG, PNG, WEBP · max 2 MB each)</span>
                    </label>
                    <input type="file" id="product_images" name="product_images[]" multiple accept="image/*" class="form-control mt-2" />
                    <div class="invalid-feedback d-block error product_image-error"></div>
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
        $(".add-product-form").submit(async function(e) {
            e.preventDefault();

            let form = new FormData(this);

            await $.ajax({
                url: "{{ route('admin.product.add') }}",
                method: "POST",
                data: form,
                contentType: false,
                processData: false,
                success: function(res) {
                    $(".error").text("");

                    if (res.status) {
                        showToast(res.message, "success");
                        window.location.href = res.route;
                    } else {
                        Object.entries(res.errors).map((ele) => {
                            $(`.${ele[0]}-error`).text(ele[1]);

                            $(`input[name='${ele[0]}'], textarea[name='${ele[0]}']`).addClass("is-invalid");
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