@extends("user.layout")

@section("title")
<title>{{ $product["name"] }} | VoltKart Electronics Store</title>
@endsection


@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/product-card.css", "resources/css/product-details.css"])
@endsection

@section("main-content")
<main>
    <section class="pd-section">
        <div class="container">

            <!-- Breadcrumb -->
            <nav class="pd-breadcrumb" aria-label="breadcrumb">
                <ol class="breadcrumb small mb-4">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="/shop">Shop</a></li>
                    <li class="breadcrumb-item"><a href="/shop?search={{ $product["category"]["name"] }}">{{ $product["category"]["name"] }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product["name"] }}</li>
                </ol>
            </nav>

            <div class="row g-4 g-xl-5">
                <!-- Gallery -->
                <div class="col-lg-6">
                    <div class="pd-main-img mb-3">
                        <span class="discount-badge" id="discountBadge">-{{ $product["discount"] }}%</span>
                        @if(str_contains($product["image"], "https://"))
                        <img id="mainImage" src="{{ $product["image"] }}" alt="{{ $product["name"] }}">
                        @else
                        <img id="mainImage" src="{{ asset("storage/".$product["image"]) }}" alt="{{ $product["name"] }}">
                        @endif
                    </div>

                    <div class="row g-2 g-md-3">
                        @foreach (json_decode($product["product_images"]) as $image)
                        <div class="col-3">
                            @if(str_contains($image, "https://"))
                            <button type="button" class="pd-thumb w-100 d-block" aria-current="true" aria-label="View image 1"
                                data-full="{{ $image }}">
                                <img src="{{ $image }}" alt="" loading="lazy">
                            </button>
                            @else
                            <button type="button" class="pd-thumb w-100 d-block" aria-current="true" aria-label="View image 1"
                                data-full="{{ asset("storage/".$image) }}">
                                <img src="{{ asset("storage/".$image) }}" alt="" loading="lazy">
                            </button>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Product info -->
                <div class="col-lg-6">
                    <span class="pd-brand">{{ $product["brand"] }}</span>
                    <h1 class="pd-title">{{ $product["name"] }}</h1>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                        <div class="pd-rating">
                        </div>
                        <span class="badge text-bg-{{($product["stock"]>0)?"success":"danger" }}">
                            @if($product["stock"]>0) <i class="bi bi-check-circle"></i>&ensp;In Stock
                            @else <i class="bi bi-bag-x"></i>&ensp;Out of Stock
                            @endif
                        </span>
                        <span class="small text-secondary">{{ strtoupper($product["slug"]) }}</span>
                    </div>

                    <div class="pd-price d-flex flex-wrap align-items-baseline gap-2 gap-md-3 mb-1">
                        <span class="now" id="priceNow">₹{{ $product["discount_price"] }}</span>
                        <span class="old" id="priceOld">₹{{ $product["price"] }}</span>
                        <span class="off" id="priceOff">{{ $product["discount"] }}% off</span>
                    </div>
                    <p class="small text-success fw-semibold mb-3" id="priceSave">You save ₹{{ $product["price"]-$product["discount_price"] }}</p>

                    <p class="text-secondary">{{ $product["description"] }}</p>

                    <!-- Quantity + actions -->
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <button type="button" id="addToCart" class="btn-vk btn-primary-vk flex-grow-1 flex-sm-grow-0 px-4"><i class="bi bi-bag-plus"></i> Add to Cart</button>
                        <button type="button" id="toggleWishlist" class="pd-wish" aria-label="Add to wishlist" aria-pressed="false"><i class="bi bi-heart"></i></button>
                    </div>

                    <!-- Trust -->
                    <div class="pd-box">
                        <div class="pd-trust">
                            <div><i class="bi bi-truck"></i><span>Free Shipping</span></div>
                            <div><i class="bi bi-shield-check"></i><span>Warranty</span></div>
                            <div><i class="bi bi-arrow-repeat"></i><span>No Returns</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs: description / specifications / reviews -->
            <div class="mt-5">
                <ul class="nav nav-pills pd-tabs gap-2 mb-3 flex-nowrap overflow-auto pb-1" id="pdTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-nowrap" id="desc-tab" data-bs-toggle="pill" data-bs-target="#desc-pane" type="button" role="tab" aria-controls="desc-pane" aria-selected="true">Description</button>
                    </li>
                </ul>

                <div class="tab-content">

                    <!-- Description -->
                    <div class="tab-pane fade show active pd-tab-panel" id="desc-pane" role="tabpanel" aria-labelledby="desc-tab" tabindex="0">
                        <h2 class="h5 mb-3">About this product</h2>
                        <p class="text-secondary">{{ $product["description"] }}</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Related products -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">You may also like</span>
                <h2>Related Products</h2>
            </div>
            <div class="row g-3 g-lg-4">
                @foreach ($relatedProducts as $related)
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge">-{{ $related["discount"] }}%</span>
                            <img src="{{ $related["image"] }}" alt="{{ $related["name"] }}" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">{{ $related["category"]["name"] }}</span>
                            <h3 class="product-title"><a href="/product-details/{{ $related["id"] }}">{{ $related["name"] }}</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><span>(2.3k)</span></div>
                            <div class="price"><span class="now">₹{{ $related["discount_price"] }}</span><span class="old">₹{{ $related["price"] }}</span></div>
                        </div>
                    </article>
                </div>
                @endforeach
                <!-- <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge badge-hot">BESTSELLER</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=600&q=80" alt="AirPulse wireless earbuds" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Headphones</span>
                            <h3 class="product-title"><a href="product-details.html">AirPulse TWS Earbuds</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><span>(3.4k)</span></div>
                            <div class="price"><span class="now">₹2,499</span><span class="old">₹3,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge">-30%</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=600&q=80" alt="PulseFit smartwatch" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Smartwatches</span>
                            <h3 class="product-title"><a href="product-details.html">PulseFit Watch S3</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><span>(920)</span></div>
                            <div class="price"><span class="now">₹6,999</span><span class="old">₹9,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge badge-new">NEW</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=600&q=80" alt="SoundWave ANC headphones" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Headphones</span>
                            <h3 class="product-title"><a href="product-details.html">SoundWave ANC Over-Ear</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><span>(540)</span></div>
                            <div class="price"><span class="now">₹7,499</span><span class="old">₹9,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div> -->
            </div>
        </div>
    </section>
</main>
@endsection


@section("script")
<script>
    $(document).ready(function() {
        $(".pd-thumb").first().addClass("active");
        $(".pd-thumb").click(function() {
            $("#mainImage").attr("src", $(this).attr("data-full"));

            $(".pd-thumb").removeClass("active");
            $(this).addClass("active");
        });
    });
</script>
@endsection