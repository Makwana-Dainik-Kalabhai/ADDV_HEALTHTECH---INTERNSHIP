@extends('admin.layout')

@section('title', 'Product Details')

@section('styles')
@vite(['resources/css/admin/product-details.css'])
@endsection

@section('main-content')
@php
$id = data_get($product, 'id');
$price = (float) data_get($product, 'price', 0);
$discount = (float) data_get($product, 'discount', 0);
$sellingPrice = (float) data_get($product, 'discount_price', $price);
$saving = max($price - $sellingPrice, 0);
$stock = (int) data_get($product, 'stock', 0);

/* Images: main image first, then everything in product_images (JSON array or plain array) */
$extra = data_get($product, 'product_images', []);
if (is_string($extra)) { $extra = json_decode($extra, true) ?: []; }
$gallery = collect([data_get($product, 'image')])->merge($extra)->filter()->unique()->values();

if ($stock <= 0) { $stockLabel='Out of stock' ; $stockBadge='bg-danger-subtle text-danger-emphasis' ; $stockBar='bg-danger' ; }
    elseif ($stock <=5) { $stockLabel='Low stock' ; $stockBadge='bg-warning-subtle text-warning-emphasis' ; $stockBar='bg-warning' ; }
    else { $stockLabel='In stock' ; $stockBadge='bg-success-subtle text-success-emphasis' ; $stockBar='bg-success' ; }

    $created=data_get($product, 'created_at' ) ? \Carbon\Carbon::parse(data_get($product, 'created_at' )) : null;
    $updated=data_get($product, 'updated_at' ) ? \Carbon\Carbon::parse(data_get($product, 'updated_at' )) : null;
    @endphp

    <!-- Heading -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="/admin" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="/admin/products" class="text-decoration-none">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Details</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0">Product Details <small class="fs-6 fw-normal text-secondary">ID #{{ $id }}</small></h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="/admin/products" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-arrow-left"></i> Back to products</a>
            <a href="/product-details/{{ $id }}" target="_blank" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-box-arrow-up-right"></i> View in store</a>
            <a href="/admin/products/{{ $id }}/edit" class="btn-vk btn-primary-vk btn-sm-vk"><i class="bi bi-pencil"></i> Edit product</a>
        </div>
    </div>

    <div class="row g-4">

        <!-- ================= Gallery ================= -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-md-4">
                    <div class="show-main">
                        @if($gallery->isNotEmpty())
                        @if(str_contains($gallery->first(), "https://"))
                        <img id="mainImage" src="{{ $gallery->first() }}" alt="{{ data_get($product, 'name') }}">
                        @else
                        <img id="mainImage" src="{{ asset("storage/".$gallery->first()) }}" alt="{{ data_get($product, 'name') }}">
                        @endif
                        @else
                        <div class="show-ph"><i class="bi bi-image"></i><span>No image uploaded</span></div>
                        @endif
                        @if($discount > 0)<span class="badge rounded-pill text-bg-danger show-off">-{{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}%</span>@endif
                    </div>

                    @if($gallery->count() > 1)
                    <div class="row g-2 mt-1">
                        @foreach($gallery as $img)
                        <div class="col-3">
                            <button type="button" class="thumb-btn {{ $loop->first ? 'active' : '' }}" data-src="{{ $img }}" aria-label="Show image {{ $loop->iteration }}">
                                @if(str_contains($img, "https://"))
                                <img src="{{ $img }}" alt="" loading="lazy">
                                @else
                                <img src="{{ asset("storage/$img") }}" alt="" loading="lazy">
                                @endif
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <p class="small text-secondary text-center mt-3 mb-0"><i class="bi bi-images"></i> {{ $gallery->count() }} images</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- ================= Summary ================= -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis"><i class="bi bi-grid"></i> {{ data_get($product, 'category.name', 'Uncategorised') }}</span>
                        @if(data_get($product, 'brand'))
                        <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis"><i class="bi bi-award"></i> {{ data_get($product, 'brand') }}</span>
                        @endif
                        <span class="badge rounded-pill {{ $stockBadge }}">{{ $stockLabel }}</span>
                    </div>

                    <h2 class="h3 mb-3">{{ data_get($product, 'name') }}</h2>

                    <div class="d-flex flex-wrap align-items-baseline gap-2 gap-md-3">
                        <span class="show-price">₹{{ number_format($sellingPrice, 2) }}</span>
                        @if($discount > 0)
                        <span class="text-secondary text-decoration-line-through fs-5">₹{{ number_format($price, 2) }}</span>
                        <span class="badge text-bg-success">{{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}% off</span>
                        @endif
                    </div>
                    @if($saving > 0)
                    <p class="small text-success fw-semibold mt-1 mb-0">Customers save ₹{{ number_format($saving, 2) }}</p>
                    @endif
                </div>
            </div>

            <!-- Quick numbers -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="fact-card"><i class="bi bi-tag"></i><small>Selling price</small><strong>₹{{ number_format($sellingPrice) }}</strong></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fact-card"><i class="bi bi-currency-rupee"></i><small>Price (MRP)</small><strong>₹{{ number_format($price) }}</strong></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fact-card"><i class="bi bi-percent"></i><small>Discount</small><strong>{{ rtrim(rtrim(number_format($discount, 2), '0'), '.') ?: 0 }}%</strong></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fact-card"><i class="bi bi-boxes"></i><small>In stock</small><strong>{{ $stock }}</strong></div>
                </div>
            </div>

            <!-- Stock level -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="h6 mb-0">Stock level</h3>
                        <span class="badge rounded-pill {{ $stockBadge }}">{{ $stockLabel }}</span>
                    </div>
                    <div class="progress" style="height: 8px;" role="progressbar" aria-label="Stock level" aria-valuenow="{{ min($stock, 100) }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar {{ $stockBar }}" style="width: {{ min($stock, 100) }}%"></div>
                    </div>
                    <small class="text-secondary d-block mt-2">{{ $stock }} unit(s) available</small>
                </div>
            </div>
        </div>

        <!-- ================= Description ================= -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-md-4">
                    <h3 class="h5 detail-title"><i class="bi bi-card-text"></i> Description</h3>
                    @if(data_get($product, 'description'))
                    <p class="text-secondary mb-0 desc-text">{{ data_get($product, 'description') }}</p>
                    @else
                    <p class="text-secondary fst-italic mb-0">No description added for this product.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- ================= Product information ================= -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-md-4">
                    <h3 class="h5 detail-title"><i class="bi bi-info-circle"></i> Product Information</h3>
                    <dl class="info-list mb-0">
                        <div>
                            <dt>Product ID</dt>
                            <dd>#{{ $id }}</dd>
                        </div>
                        <div>
                            <dt>Name</dt>
                            <dd>{{ data_get($product, 'name') }}</dd>
                        </div>
                        <div>
                            <dt>Slug</dt>
                            <dd class="text-break"><code>{{ data_get($product, 'slug', '—') }}</code></dd>
                        </div>
                        <div>
                            <dt>Brand</dt>
                            <dd>{{ data_get($product, 'brand') ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt>Category</dt>
                            <dd>{{ data_get($product, 'category.name', '—') }} <small class="text-secondary">(ID {{ data_get($product, 'category_id') }})</small></dd>
                        </div>
                        <div>
                            <dt>Price (MRP)</dt>
                            <dd>₹{{ number_format($price, 2) }}</dd>
                        </div>
                        <div>
                            <dt>Discount</dt>
                            <dd>{{ rtrim(rtrim(number_format($discount, 2), '0'), '.') ?: 0 }}%</dd>
                        </div>
                        <div>
                            <dt>Discount price</dt>
                            <dd>₹{{ number_format($sellingPrice, 2) }}</dd>
                        </div>
                        <div>
                            <dt>Stock</dt>
                            <dd>{{ $stock }} units</dd>
                        </div>
                        <div>
                            <dt>Images</dt>
                            <dd>{{ $gallery->count() }}</dd>
                        </div>
                        <div>
                            <dt>Created</dt>
                            <dd>{{ $created ? $created->format('d M Y, h:i A') : '—' }}</dd>
                        </div>
                        <div>
                            <dt>Last updated</dt>
                            <dd>{{ $updated ? $updated->format('d M Y, h:i A') : '—' }} @if($updated)<small class="text-secondary d-block">{{ $updated->diffForHumans() }}</small>@endif</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

    </div>
    @endsection

    @section('script')
    <script>
        $(function() {
            /* Switch the large image when a thumbnail is clicked */
            $('.thumb-btn').on('click', function() {
                $('#mainImage').attr('src', $(this).data('src'));
                $('.thumb-btn').removeClass('active');
                $(this).addClass('active');
            });
        });
    </script>
    @endsection