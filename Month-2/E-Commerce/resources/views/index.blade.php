@extends("user.layout")

@section("title")
<title>VoltKart | Premium Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/product-card.css", "resources/css/home.css"])
@endsection

<div class="toast-container position-fixed top-0 end-0 p-3">

    <div id="toast"
        class="toast align-items-center border-0"
        role="alert"
        aria-live="assertive"
        aria-atomic="true">

        <div class="d-flex">

            <div class="toast-body" id="toastMessage">
                Notification message
            </div>

            <button type="button"
                class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"
                aria-label="Close">
            </button>

        </div>

    </div>
</div>

@section("main-content")
<main>

    <!-- 3. Hero -->
    <section class="hero" id="home">
        <div class="container position-relative">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 fade-up">
                    <span class="hero-tag"><i class="bi bi-stars text-warning"></i> New arrivals for 2026</span>
                    <h1>Upgrade Your World With <span class="highlight">Next-Gen</span> Tech</h1>
                    <p class="lead">Discover premium smartphones, laptops, audio and gaming gear from the world's top brands — with genuine warranty and fast delivery.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="/shop" class="btn-vk btn-accent-vk">Shop Now <i class="bi bi-arrow-right"></i></a>
                        <a href="/categories" class="btn-vk btn-outline-vk">Explore Products</a>
                    </div>
                    <div class="hero-stats">
                        <div><strong>{{ $customers }}+</strong><span>Happy customers</span></div>
                        <div><strong>{{ sizeof($products) }}+</strong><span>Products</span></div>
                        <div><strong>4.8★</strong><span>Average rating</span></div>
                    </div>
                </div>
                <div class="col-lg-6 fade-up">
                    <div class="hero-image-wrap">
                        <img class="hero-image" src="https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1000&q=80" alt="Premium electronics gadgets on a desk">
                        <div class="hero-chip chip-1"><i class="bi bi-shield-check"></i> 1-Year Warranty</div>
                        <div class="hero-chip chip-2"><i class="bi bi-percent"></i> Up to 40% OFF</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Categories -->
    <section class="section" id="categories">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Browse</span>
                <h2>Shop by Category</h2>
                <p>Everything you need, neatly organised.</p>
            </div>
            <div class="row g-3 g-lg-4 justify-content-center">
                @foreach ($categories as $cat)
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="/shop?search={{ $cat['name'] }}" class="category-card">
                        <img src="{{ $cat['image'] }}" alt="Laptops" loading="lazy">
                        <div class="cat-info">
                            <h3>{{ $cat["name"] }}</h3><small>{{ $cat["products_count"] }}</small>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. Featured products -->
    <section class="section section-alt" id="featured">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Handpicked</span>
                <h2>Featured Products</h2>
                <p>Top-rated gadgets chosen by our experts.</p>
            </div>
            <div class="row g-3 g-lg-4">
                @foreach ($products as $pr)
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge">-{{ $pr["discount"] }}%</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="{{ $pr["image"] }}" alt="Flagship smartphone" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">{{ $pr["category"]["name"] }}</span>
                            <h3 class="product-title"><a href="#">{{ $pr["name"] }}</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><span>(1.2k)</span></div>
                            <div class="price"><span class="now">₹{{ $pr["discount_price"] }}</span><span class="old">₹{{ $pr["price"] }}</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                @endforeach
                <!-- <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge">-15%</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=600&q=80" alt="Ultrabook laptop" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Laptops</span>
                            <h3 class="product-title"><a href="#">AeroBook Air 14"</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><span>(860)</span></div>
                            <div class="price"><span class="now">₹84,990</span><span class="old">₹99,990</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge badge-new">NEW</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=600&q=80" alt="Wireless headphones" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Headphones</span>
                            <h3 class="product-title"><a href="#">SoundWave ANC Over-Ear</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><span>(540)</span></div>
                            <div class="price"><span class="now">₹7,499</span><span class="old">₹9,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge">-30%</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?auto=format&fit=crop&w=600&q=80" alt="Smartwatch" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Smartwatches</span>
                            <h3 class="product-title"><a href="#">PulseFit Watch S3</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><span>(920)</span></div>
                            <div class="price"><span class="now">₹6,999</span><span class="old">₹9,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div> -->
            </div>
        </div>
    </section>

    <!-- 6. Special offer banner -->
    <section class="section">
        <div class="container">
            <div class="offer-banner">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="offer-code">CODE: VOLT25</span>
                        <h2>Mega Tech Sale — Save <span>Up to 40%</span></h2>
                        <p class="mb-4">Grab exclusive discounts on laptops, audio and wearables. Limited stock, limited time — plus no-cost EMI on select cards.</p>
                        <a href="#deals" class="btn-vk btn-accent-vk">Grab the Offer <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="col-lg-5">
                        <img class="offer-img" src="https://images.unsplash.com/photo-1468495244123-6c6c332eeece?auto=format&fit=crop&w=800&q=80" alt="Electronics sale products" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Best sellers -->
    <section class="section section-alt" id="best-sellers">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end section-heading">
                <div>
                    <span class="eyebrow">Popular</span>
                    <h2 class="mb-1">Best Sellers</h2>
                    <p>What everyone is buying right now.</p>
                </div>
                <a href="#" class="btn-vk btn-primary-vk btn-sm-vk mt-3 mt-md-0">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge badge-hot">BESTSELLER</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=600&q=80" alt="True wireless earbuds" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Headphones</span>
                            <h3 class="product-title"><a href="#">AirPulse TWS Earbuds</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><span>(3.4k)</span></div>
                            <div class="price"><span class="now">₹2,499</span><span class="old">₹3,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge badge-hot">BESTSELLER</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1608043152269-423dbba4e7e8?auto=format&fit=crop&w=600&q=80" alt="Bluetooth speaker" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Accessories</span>
                            <h3 class="product-title"><a href="#">BoomBox Portable Speaker</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><span>(2.1k)</span></div>
                            <div class="price"><span class="now">₹3,299</span><span class="old">₹4,499</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge badge-hot">BESTSELLER</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=600&q=80" alt="Tablet" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Tablets</span>
                            <h3 class="product-title"><a href="#">TabMax 11" Wi-Fi</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><span>(1.6k)</span></div>
                            <div class="price"><span class="now">₹26,999</span><span class="old">₹32,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-6 col-lg-3">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge badge-hot">BESTSELLER</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=600&q=80" alt="Wireless mouse" loading="lazy">
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Accessories</span>
                            <h3 class="product-title"><a href="#">GlideX Wireless Mouse</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><span>(4.0k)</span></div>
                            <div class="price"><span class="now">₹1,199</span><span class="old">₹1,799</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Why choose us -->
    <section class="section" id="why-us">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Why VoltKart</span>
                <h2>Shop With Confidence</h2>
                <p>We make buying electronics simple, safe and rewarding.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-6 col-lg-3">
                    <div class="card-vk feature-box">
                        <div class="feature-icon"><i class="bi bi-truck"></i></div>
                        <h3>Free Shipping</h3>
                        <p>Free delivery on all orders above ₹999, across India.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk feature-box">
                        <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                        <h3>Secure Payments</h3>
                        <p>100% protected payments with UPI, cards and net banking.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk feature-box">
                        <div class="feature-icon"><i class="bi bi-arrow-repeat"></i></div>
                        <h3>Easy Returns</h3>
                        <p>Hassle-free 10-day returns and replacement policy.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk feature-box">
                        <div class="feature-icon"><i class="bi bi-headset"></i></div>
                        <h3>24/7 Support</h3>
                        <p>Our experts are always here to help, day or night.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Latest deals -->
    <section class="section section-alt" id="deals">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Limited Time</span>
                <h2>Latest Deals</h2>
                <p>Grab them before they're gone.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-12 col-sm-6 col-lg-4">
                    <article class="card-vk product-card deal-card">
                        <div class="product-img">
                            <span class="discount-badge">-35% OFF</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=700&q=80" alt="4K monitor" loading="lazy">
                            <div class="deal-timer"><i class="bi bi-clock-history"></i> Ends in 2 days</div>
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Monitors</span>
                            <h3 class="product-title"><a href="#">UltraView 27" 4K Monitor</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><span>(780)</span></div>
                            <div class="stock-note">Only 12 left in stock</div>
                            <div class="progress-slim"><span style="width: 78%"></span></div>
                            <div class="price"><span class="now">₹21,999</span><span class="old">₹33,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <article class="card-vk product-card deal-card">
                        <div class="product-img">
                            <span class="discount-badge">-40% OFF</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1502920917128-1aa500764cbd?auto=format&fit=crop&w=700&q=80" alt="Mirrorless camera" loading="lazy">
                            <div class="deal-timer"><i class="bi bi-clock-history"></i> Ends in 1 day</div>
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Cameras</span>
                            <h3 class="product-title"><a href="#">SnapPro Mirrorless Camera</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><span>(430)</span></div>
                            <div class="stock-note">Only 7 left in stock</div>
                            <div class="progress-slim"><span style="width: 88%"></span></div>
                            <div class="price"><span class="now">₹38,999</span><span class="old">₹64,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-lg-4 mx-sm-auto mx-lg-0">
                    <article class="card-vk product-card deal-card">
                        <div class="product-img">
                            <span class="discount-badge">-25% OFF</span>
                            <button class="wishlist-btn" aria-label="Add to wishlist"><i class="bi bi-heart"></i></button>
                            <img src="https://images.unsplash.com/photo-1473968512647-3e447244af8f?auto=format&fit=crop&w=700&q=80" alt="Camera drone" loading="lazy">
                            <div class="deal-timer"><i class="bi bi-clock-history"></i> Ends in 3 days</div>
                        </div>
                        <div class="product-body">
                            <span class="product-cat">Drones</span>
                            <h3 class="product-title"><a href="#">SkyLens 4K Camera Drone</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><span>(310)</span></div>
                            <div class="stock-note">Only 20 left in stock</div>
                            <div class="progress-slim"><span style="width: 60%"></span></div>
                            <div class="price"><span class="now">₹29,999</span><span class="old">₹39,999</span></div>
                            <button class="add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. Newsletter -->
    <section class="section">
        <div class="container">
            <div class="newsletter">
                <h2>Get 10% Off Your First Order</h2>
                <p class="mb-0">Subscribe for exclusive deals, new launches and tech tips. No spam, ever.</p>
                <form class="newsletter-form" action="#" onsubmit="return false">
                    <input type="email" placeholder="Enter your email address" aria-label="Email address" required>
                    <button type="submit" class="btn-vk btn-accent-vk">Subscribe <i class="bi bi-send"></i></button>
                </form>
            </div>
        </div>
    </section>

</main>
@endsection