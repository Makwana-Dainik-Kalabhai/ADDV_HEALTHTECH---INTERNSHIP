@extends("user.layout")

@section("title")
<title>Shop | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/product-card.css", "resources/css/shop.css"])
@endsection

@section("main-content")
<main>

    <!-- Page banner -->
    <section class="page-banner">
        <div class="container">
            <ul class="breadcrumb-vk">
                <li><a href="/">Home</a></li>
                <li>Shop</li>
            </ul>
            <h1>Shop All Electronics</h1>
            <p>Find the perfect gadget — genuine products, best prices, fast delivery.</p>
        </div>
    </section>

    <!-- Shop -->
    <section class="section-sm">
        <div class="container">

            <!-- Layout wrapper: category radios live inside so CSS :has() can filter products -->
            <div class="shop-layout">

                <label for="filter-toggle" class="filter-toggle-btn mb-3"><i class="bi bi-sliders"></i> Filters</label>
                <input type="checkbox" id="filter-toggle" class="filter-toggle-input">

                <div class="row g-4">

                    <!-- Sidebar -->
                    <aside class="col-lg-3" aria-label="Product filters">
                        <div class="filter-sidebar">
                            <div class="filter-card">

                                <div class="filter-group categories-group">
                                    <h3>Categories</h3>
                                    <label class="check-item"><input type="radio" name="cat" id="cat-all" value="all" checked> All Products <small>12</small></label>
                                </div>

                                <div class="filter-group">
                                    <h3>Price Range</h3>
                                    <div class="price-inputs">
                                        <input type="number" value="70000" class="min-price" placeholder="₹ Min" aria-label="Minimum price" min="0">
                                        <span>–</span>
                                        <input type="number" value="100000" class="max-price" placeholder="₹ Max" aria-label="Maximum price" min="0">
                                    </div>
                                </div>

                                <div class="filter-group brands-group">
                                    <h3>Brand</h3>
                                </div>

                                <div class="filter-actions">
                                    <button type="submit" class="btn-vk btn-primary-vk apply-filter">Apply</button>
                                    <button type="reset" class="btn-vk btn-light-vk reset-filter">Reset</button>
                                </div>
                            </div>

                            <div class="sidebar-promo d-none d-lg-block">
                                <h3>Extra 10% OFF</h3>
                                <p>On your first order. Use code <strong>WELCOME10</strong></p>
                                <a href="index.html#deals" class="btn-vk btn-accent-vk btn-sm-vk">View Deals</a>
                            </div>
                        </div>
                    </aside>

                    <!-- Products -->
                    <div class="col-lg-9">

                        <div class="shop-toolbar">
                            <p></p>
                            <div class="d-flex align-items-center gap-2">
                                <label for="sort" class="small text-muted mb-0">Sort by:</label>
                                <select id="sort" class="sort-select">
                                    <option value="id">Default</option>
                                    <option value="priceLtH">Price: Low to High</option>
                                    <option value="priceHtL">Price: High to Low</option>
                                    <option value="discount">Discount (High to Low)</option>
                                    <option value="created_at">Newest Arrivals</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 g-lg-4 products-list position-relative">
                        </div>

                        <div id="noProducts" class="no-products d-none card-vk" role="status" aria-live="polite">
                            <div class="no-products-icon"><i class="bi bi-search"></i></div>
                            <h2>No products found</h2>
                            <p>We couldn't find any products matching your filters. Try a different category or adjust the price range.</p>
                            <button type="button" id="clearFilters" class="btn-vk btn-primary-vk"><i class="bi bi-arrow-counterclockwise"></i> Clear Filters</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust strip -->
            <div class="trust-strip mt-5">
                <div class="trust-item"><i class="bi bi-truck"></i>
                    <div><strong>Free Shipping</strong><span>On orders over ₹999</span></div>
                </div>
                <div class="trust-item"><i class="bi bi-shield-lock"></i>
                    <div><strong>Secure Payments</strong><span>100% protected</span></div>
                </div>
                <div class="trust-item"><i class="bi bi-arrow-repeat"></i>
                    <div><strong>Easy Returns</strong><span>10-day policy</span></div>
                </div>
                <div class="trust-item"><i class="bi bi-headset"></i>
                    <div><strong>24/7 Support</strong><span>Always here to help</span></div>
                </div>
            </div>

        </div>
    </section>

    <!-- Newsletter -->
    <section class="section-sm">
        <div class="container">
            <div class="newsletter">
                <h2>Get 10% Off Your First Order</h2>
                <p class="mb-0">Subscribe for exclusive deals, new launches and tech tips.</p>
                <form class="newsletter-form" action="#" onsubmit="return false">
                    <input type="email" placeholder="Enter your email address" aria-label="Email address" required>
                    <button type="submit" class="btn-vk btn-accent-vk">Subscribe <i class="bi bi-send"></i></button>
                </form>
            </div>
        </div>
    </section>
</main>
@endsection



@section("script")
<script>
    const params = new URLSearchParams(window.location.search);

    let searchProduct = params.get("search")??"";


    const updateProductList = (res) => {
        $(".shop-toolbar p").html(`Showing <strong>${res.length}</strong> ${res.length>1?"products":"product"}`);
        if (res.length <= 0) {
            $(".products-list").hide();
            $(".no-products").removeClass("d-none").addClass("d-block");
            return;
        }

        $(".products-list").show().empty();
        $(".no-products").removeClass("d-block").addClass("d-none");


        res.map((ele) => {
            $(".products-list").append(
                `
            <div class="col-6 col-md-4 product-item cat-${ele.category.name} price-${ele.discount_price} brand-${ele.brand}">
                <article class="card-vk product-card">
                    <div class="product-img">
                        <span class="discount-badge">-${ele.discount}%</span>
                        @if(Auth::check())
                            <button class="wishlist-btn" data-id="${ele.id}" aria-label="Add to wishlist"><i class="bi bi-heart${(ele.is_wishlisted > 0) ? "-fill text-danger" : ""}"></i></button>
                        @else
                        <a class="wishlist-btn"><i class="bi bi-heart"></i></a>
                        @endif
                        <img src="${ele.image}" alt="${ele.name}" loading="lazy">
                    </div>
                    <div class="product-body">
                        <span class="product-cat">${ele.category.name}</span>
                        <h3 class="product-title"><a href="/product-details/${ele.id}">${ele.name}</a></h3>
                        <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><span>(1.2k)</span></div>
                        <div class="price"><span class="now">₹${ele.discount_price}</span><span class="old">₹${ele.price}</span></div>
                        
                        <div class="cart-btn">
                            ${(!ele.cart_exist)?
                            `<button class="add-cart" data-id="${ele.id}"><i class="bi bi-cart-plus"></i> Add to Cart</button>`
                            :`<a href="/cart"><button class="view-cart"><i class="bi bi-bag-check"></i> View Cart</button></a>`}
                        </div>
                    </div>
                </article>
            </div>
        `
            );
        });

        $(".products-list").removeClass("py-10");
    }


    const getCategoryList = async (route) => {
        await $.ajax({
            url: `${route}`,
            method: "GET",
            success: function(res) {
                res.map((ele) => {
                    $(".categories-group").append(
                        `<label class="check-item"><input type="radio" name="cat" value="${ele.id}"> ${ele.name} <small>${(ele.products).length}</small></label>`
                    );
                });
            }
        });
    }


    const getBrandList = async (route, searchProduct) => {
        await $.ajax({
            url: `${route}`,
            method: "GET",
            data: {
                search: searchProduct
            },
            success: function(res) {
                res.map((ele) => {
                    $(".brands-group").append(
                        `<label class="check-item"><input type="checkbox" name="brand" value="${ele.brand}"> ${ele.brand}</label>`
                    );
                });
            }
        });
    }




    const getAllProducts = async (route, searchProduct) => {
        $(".products-list").addClass("py-10");
        $(".products-list").append(`<div class="w-100 d-flex justify-content-center">
            <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
              <span class="visually-hidden">Loading…</span>
            </div>
        </div>`);

        const res = await $.ajax({
            url: `${route}`,
            method: "GET",
            data: {
                search: searchProduct
            },
            success: function(res) {
                console.log(res);
                updateProductList(res);
            }
        });
    }




    const applyFilter = async (route, searchProduct) => {
        $(".products-list").append(`
        <div class="w-100 d-flex justify-content-center">
            <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
              <span class="visually-hidden">Loading…</span>
            </div>
        </div>
        `);

        let category_id = $("[name='cat']:checked").val();
        let minPrice = Number.parseInt($(".min-price").val());
        let maxPrice = Number.parseInt($(".max-price").val());
        let brands = $("input[name='brand']:checked").map(function() {
            return this.value;
        }).get();

        if (minPrice > maxPrice) showToast("Minimum price must be less than Maximum price");


        await $.ajax({
            url: `${route}`,
            method: "POST",
            data: {
                search: searchProduct,
                category_id,
                minPrice,
                maxPrice,
                brands
            },
            success: function(res) {
                updateProductList(res);
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }


    const resetFilter = async () => {
        getAllProducts("{{ route('products.list') }}", searchProduct);
        $("#cat-all").prop("checked", true);
        $(".min-price").val("");
        $(".max-price").val("");
        $("input[name='brand']").prop("checked", false);
    }


    const sortProducts = async (route, sort, searchProduct) => {
        await $.ajax({
            url: `${route}`,
            method: "POST",
            data: {
                sort,
                search: searchProduct
            },
            success: function(res) {
                updateProductList(res);
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }


    const updateWishlist = async (children, route, product_id) => {
        await $.ajax({
            url: `${route}`,
            method: "POST",
            data: {
                product_id
            },
            success: function(res) {
                if (res && res.status) {
                    children.toggleClass("bi-heart").toggleClass("bi-heart-fill").toggleClass("text-danger");

                    if (res.wishlistCount > 0) {
                        $(".wishlist-count").show();
                        $(".wishlist-count").text(res.wishlistCount);
                    } else
                        $(".wishlist-count").hide();
                }
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");

                if (xhr.status === 401) {
                    setTimeout(() => {
                        window.location.href = "/login";
                    }, 400);
                }
            }
        });
    }


    const addToCart = async (route, product_id, parent) => {
        await $.ajax({
            url: `${route}`,
            method: "POST",
            data: {
                product_id
            },
            success: function(res) {
                console.log(res);
                if (res.status) {
                    parent.html(`
                        <a href="/cart"><button class="view-cart"><i class="bi bi-bag-check"></i> View Cart</button></a>
                    `);

                    if (res.cartCount > 0) {
                        $(".cart-count").show();
                        $(".cart-count").text(res.cartCount);
                    } else
                        $(".cart-count").hide();
                }
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
                if (xhr.status === 401) {
                    setTimeout(() => {
                        window.location.href = "/login";
                    }, 400);
                }
            }
        });
    }





    $(document).ready(async function() {


        $(".products-list").empty();

        if (searchProduct != "") {
            $(".categories-group").hide();
        } else {
            $(".categories-group").show();

            // Categories list
            getCategoryList("{{ route('categories.list') }}");
        }


        // Brands list
        getBrandList("{{ route('brands.list') }}", searchProduct);


        // All Products list
        getAllProducts("{{ route('products.list') }}", searchProduct);



        // Filter Products
        $(".apply-filter").click(function() {
            $(".products-list").empty();
            applyFilter("{{ route('products.filter') }}", searchProduct);
        });


        // Reset filter
        $(".reset-filter, #clearFilters").click(function() {
            $(".products-list").empty();
            resetFilter();
        });



        // Sort Products
        $(".sort-select").on("change", async function() {
            $(".products-list").empty();
            sortProducts("{{ route('products.sort') }}", $(this).val(), searchProduct);
        });


        // Update Wishlist
        $(document).on("click", ".wishlist-btn", async function() {
            updateWishlist($(this).children(), "{{ route('wishlist.update') }}", $(this).attr("data-id"));
        });

        // Add to cart
        $(document).on("click", ".add-cart", async function() {
            addToCart("{{ route('cart.add') }}", $(this).attr("data-id"), $(this).parent());
        });
    });
</script>
@endsection