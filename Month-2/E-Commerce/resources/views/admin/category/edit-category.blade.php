@extends('admin.layout')

@section('title', 'Edit Category')

@section('styles')
@vite(['resources/css/admin/edit-product.css', 'resources/css/admin/edit-category.css'])
@endsection

@section('main-content')

<form class="edit-category-form" enctype="multipart/form-data">
    @csrf

    <!-- Heading -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="/admin" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/categories" class="text-decoration-none">Categories</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0">Edit Category <small class="fs-6 fw-normal text-secondary">ID #{{ $category->id }}</small></h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="/admin/categories" class="btn-vk btn-light-vk btn-sm-vk">Cancel</a>
            <button type="submit" class="btn-vk btn-primary-vk btn-sm-vk"><i class="bi bi-check2-circle"></i> Save Changes</button>
        </div>
    </div>

    <div class="row g-4">

        <!-- ================= Left column ================= -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 form-section-title"><i class="bi bi-info-circle"></i> Category Information</h2>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="name" class="form-label fw-semibold small">Category name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control form-control-lg"
                                value="{{ old('name', $category->name) }}" maxlength="100" required>
                            <div class="invalid-feedback error name-error"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="department" class="form-label fw-semibold small">Department <span class="text-danger">*</span></label>
                            <select id="department" name="department" class="form-select" required>
                                <option value="" disabled>Select a department</option>
                                <option value="Mobiles & Wearables" {{ $category->department === "Mobiles & Wearables" ? 'selected' : '' }}>Mobiles & Wearables</option>
                                <option value="Computing" {{ $category->department === "Computing" ? 'selected' : '' }}>Computing</option>
                                <option value="Audio & Imaging" {{ $category->department === "Audio & Imaging" ? 'selected' : '' }}>Audio & Imaging</option>
                                <option value="Gaming & More" {{ $category->department === "Gaming & More" ? 'selected' : '' }}>Gaming & More</option>
                            </select>
                            <div class="invalid-feedback error department-error"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="slug" class="form-label fw-semibold small">Slug <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text slug-prefix">/category/</span>
                                <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                                    value="{{ old('slug', data_get($category, 'slug')) }}" maxlength="120" pattern="[a-z0-9]+(-[a-z0-9]+)*" required>
                                <div class="invalid-feedback error category-error"></div>
                            </div>
                            <div class="form-text">Lowercase letters, numbers and hyphens only.</div>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold small">Description</label>
                            <textarea id="description" name="description" rows="6" class="form-control"
                                placeholder="A short description shown to customers">{{ old('description', data_get($category, 'description')) }}</textarea>
                            <div class="invalid-feedback error description-error"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Right column ================= -->
        <div class="col-xl-4">

            <!-- Image -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 form-section-title"><i class="bi bi-image"></i> Category Image</h2>

                    <div class="cat-preview">
                        @if($category->image!="")
                            @if(str_contains($category->image, "https://"))
                            <img src="{{ $category->image }}" class="category-image-src" alt="{{ data_get($category, 'name') }}">
                            @else
                            <img src="{{ asset("storage/$category->image") }}" class="category-image-src" alt="{{ data_get($category, 'name') }}">
                            @endif
                        @else
                        <i class="bi bi-grid"></i>
                        @endif
                    </div>

                    <label for="image" class="upload-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <strong>{{ $category->image ? 'Replace image' : 'Upload image' }}</strong>
                        <span class="small text-secondary">JPG, PNG or WEBP · max 2 MB</span>
                    </label>
                    <input type="file" id="image" name="category_image" class="form-control mt-2" accept="image/png, image/jpeg, image/webp">
                    <div class="invalid-feedback error image-error"></div>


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
                            <label for="category_image" class="form-label fw-semibold small">Category Image</label>

                            <input disabled type="text" id="category_image" name="category_image_url" class="form-control"
                                value="{{ ($category->image!="" && str_contains($category->image, "https://"))?$category->image:old('category_image') }}" maxlength="100" placeholder="https://">
                            <div class="invalid-feedback error image-error"></div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Record info (read-only) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 form-section-title"><i class="bi bi-clock-history"></i> Record</h2>
                    <dl class="info-list mb-0">
                        <div>
                            <dt>Category ID</dt>
                            <dd>#{{ $category->id }}</dd>
                        </div>
                        <div>
                            <dt>Created</dt>
                            <dd>{{ $category->created_at ? $category->created_at->format('d M Y, h:i A') : '—' }}</dd>
                        </div>
                        <div>
                            <dt>Last updated</dt>
                            <dd>{{ $category->updated_at ? $category->updated_at->format('d M Y, h:i A') : '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Actions -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-md-4 d-grid gap-2">
                    <button type="submit" class="btn-vk btn-primary-vk w-100 py-3"><i class="bi bi-check2-circle"></i> Save Changes</button>
                    <a href="/admin/categories" class="btn-vk btn-light-vk w-100">Cancel</a>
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
                $("[name='category_image_url']").attr("disabled", false);
                $("[name='category_image']").attr("disabled", true);
            } else {
                $("[name='category_image_url']").attr("disabled", true);
                $("[name='category_image']").attr("disabled", false);
            }
        });



        $(".edit-category-form").submit(async function(e) {
            e.preventDefault();

            let form = new FormData(this);

            await $.ajax({
                url: "{{ route('admin.category.edit', request('id')) }}",
                method: "POST",
                data: form,
                contentType: false,
                processData: false,
                success: function(res) {
                    $(".error").text("");
                    if (res && res.status) {
                        $(".category-image-src").attr("src", res.category_image);
                        showToast(res.message, "success");
                    } else {
                        Object.entries(res.errors).map((ele) => {
                            alert(ele[0]);
                            $(`.${ele[0]}-error`).text(ele[1]);

                            $(`[name='${ele[0]}']`).addClass("is-invalid");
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