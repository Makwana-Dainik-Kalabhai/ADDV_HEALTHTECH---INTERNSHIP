@extends('admin.layout')

@section('title', 'Edit Category')

@section('styles')
@vite(['resources/css/admin/edit-product.css', 'resources/css/admin/edit-category.css'])
@endsection

@section('main-content')

<form action="{{ route('admin.category.add') }}" method="post" class="edit-category-form" enctype="multipart/form-data">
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
                                value="{{ old('name') }}" maxlength="100" required>
                            <div class="invalid-feedback error name-error"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="department" class="form-label fw-semibold small">Department <span class="text-danger">*</span></label>
                            <select id="department" name="department" class="form-select" required>
                                <option value="" disabled>Select a department</option>
                                <option value="Mobiles & Wearables">Mobiles & Wearables</option>
                                <option value="Computing">Computing</option>
                                <option value="Audio & Imaging">Audio & Imaging</option>
                                <option value="Gaming & More">Gaming & More</option>
                            </select>
                            <div class="invalid-feedback error department-error"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="slug" class="form-label fw-semibold small">Slug <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text slug-prefix">/category/</span>
                                <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror"
                                    value="{{ old('slug') }}" maxlength="120" pattern="[a-z0-9]+(-[a-z0-9]+)*" required>
                                <div class="invalid-feedback error category-error"></div>
                            </div>
                            <div class="form-text">Lowercase letters, numbers and hyphens only.</div>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-semibold small">Description</label>
                            <textarea id="description" name="description" rows="6" class="form-control"
                                placeholder="A short description shown to customers">{{ old('description') }}</textarea>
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
                        <i class="bi bi-grid"></i>
                    </div>

                    <label for="image" class="upload-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <strong>Upload image</strong>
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
                                value="{{ old('category_image') }}" maxlength="100" placeholder="https://">
                            <div class="invalid-feedback error image-error"></div>
                        </div>
                    </div>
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