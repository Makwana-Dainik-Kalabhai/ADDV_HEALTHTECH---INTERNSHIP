@extends("user.layout")

@section("title")
<title>My Wishlist | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/product-card.css", "resources/css/wishlist.css"])
@endsection

@section("main-content")
<main>
    <section class="wishlist-section">
        <div class="container">

            <!-- Heading -->
            <div class="wishlist-heading mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-2">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Wishlist</li>
                    </ol>
                </nav>
                <h1>My Wishlist</h1>
                <p class="text-secondary mb-0">Products you love, saved for later.</p>
            </div>

            <!-- Wishlist content (hidden by jQuery when empty) -->
            <div id="wishlistContent" class="wishlist-content">

                <!-- Toolbar -->
                <div class="bg-white border rounded-4 shadow-sm p-3 p-md-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="d-flex flex-wrap gap-4">
                        <div class="wishlist-stat">
                            <strong><span id="itemCount"></span></strong>
                            <span id="itemLabel">items saved</span>
                        </div>
                        <div class="wishlist-stat">
                            <strong id="inStockCount"></strong>
                            <span>In stock</span>
                        </div>
                        <div class="wishlist-stat">
                            <strong id="totalValue"></strong>
                            <span>Total value</span>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" id="moveAll" class="btn-vk btn-primary-vk btn-sm-vk"><i class="bi bi-bag-plus"></i> Move All to Cart</button>
                        <button type="button" id="clearAllBtn" class="btn-vk btn-light-vk btn-sm-vk clear-wishlist" data-bs-toggle="modal" data-bs-target="#clearModal"><i class="bi bi-trash3"></i> Clear Wishlist</button>
                    </div>
                </div>

                <!-- Items -->
                <div class="row g-3 g-lg-4 wishlist-grid" id="wishlistGrid">
                </div>

                <div class="text-center mt-5">
                    <a href="/shop" class="btn-vk btn-light-vk"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
                </div>
            </div>

            <!-- Empty state -->
            <div id="emptyState" class="empty-state card-vk d-none">
                <div class="empty-icon"><i class="bi bi-heart"></i></div>
                <h2>Your wishlist is empty</h2>
                <p>Tap the heart on any product to save it here and keep track of the gadgets you love.</p>
                <a href="/shop" class="btn-vk btn-primary-vk"><i class="bi bi-shop"></i> Start Shopping</a>
            </div>

        </div>
    </section>
</main>
@endsection

@section("script")
<script>
    $(document).ready(function() {

        function updateProductList(res) {
            let itemCount = 0,
                inStockCount = 0,
                totalValue = 0;

            $(".wishlist-grid").empty();

            res.map((ele) => {
                if (ele.stock > 0) inStockCount++;
                totalValue += Number.parseInt(ele.discount_price);

                $(".wishlist-grid").append(`
                <div class="col-6 col-md-4 col-xl-3 wishlist-item">
                    <article class="card-vk product-card">
                        <div class="product-img">
                            <span class="discount-badge">-${ele.discount}%</span>
                            <button type="button" data-id="${ele.id}" class="wishlist-btn remove-item" aria-label="Remove from wishlist" title="Remove"><i class="bi bi-trash3"></i></button>
                            <img src="${ele.image}" alt="${ele.name}" loading="lazy">
                            <span class="badge text-bg-${ele.stock>0?"success":"secondary"} stock-badge">${ele.stock>0?"In Stock":"Out of Stock"}</span>
                        </div>
                        <div class="product-body">
                            <span class="product-cat">${ele.category.name}</span>
                            <h3 class="product-title"><a href="#">${ele.name}</a></h3>
                            <div class="rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><span>(1.2k)</span></div>
                            <div class="added-on"><i class="bi bi-calendar-heart"></i> Added 22 Nov 2026</div>
                            <div class="price"><span class="now">₹${ele.discount_price}</span><span class="old">₹${ele.price}</span></div>
                            <button type="button" class="add-cart move-to-cart" data-id="${ele.id}" ${ele.stock>0?"":"disabled"}>
                            ${ele.stock>0?'<i class="bi bi-bag-plus"></i> Move to Cart':'<i class="bi bi-slash-circle"></i> Out of Stock'}</button>
                        </div>
                    </article>
                </div>
                `);
            });

            $("#itemCount").html(res.length);
            $("#inStockCount").html(inStockCount);
            $("#totalValue").html("₹" + totalValue);
        }


        const addToCart = async (route, product_id) => {
            await $.ajax({
                url: route,
                method: "POST",
                data: {
                    product_id
                },
                success: function() {
                    if (res && res.status) {
                        if (res.cartCount > 0) {
                            $(".cart-count").show();
                            $(".cart-count").text(res.cartCount);
                        } else
                            $(".cart-count").hide();
                    } else
                        showToast(res.message, "danger");
                },
                error: function(xhr, status, error) {
                    showToast(error, "danger");
                }
            });
        }


        async function getWishlistProducts() {
            await $.ajax({
                url: "{{ route('wishlist.list') }}",
                method: "GET",
                success: function(res) {
                    if (res.length > 0)
                        updateProductList(res);
                    else {
                        $(".empty-state").removeClass("d-none");
                        $(".empty-state").addClass("d-block");
                        $(".wishlist-content").hide();
                        $(".wishlist-count").hide();
                    }
                },
                error: function(xhr, status, error) {
                    showToast(error, "danger");
                }
            });
        }
        getWishlistProducts();



        $(document).on("click", ".wishlist-btn", async function() {
            await $.ajax({
                url: "{{ route('wishlist.update') }}",
                method: "POST",
                data: {
                    product_id: $(this).attr("data-id")
                },
                success: function(res) {
                    getWishlistProducts();

                    let wishlistCount = $(".wishlist-count").text();
                    if (wishlistCount > 1) {
                        $(".wishlist-count").show();
                        $(".wishlist-count").text(wishlistCount - 1);
                    }
                },
                error: function(xhr, status, error) {
                    showToast(error, "danger");
                }
            });
        });



        $(document).on("click", ".clear-wishlist", async function() {

            if (confirm("Are you sure to remove all items from wishlist?")) {
                await $.ajax({
                    url: "{{ route('wishlist.clear') }}",
                    method: "GET",
                    success: function(res) {
                        $(".empty-state").removeClass("d-none");
                        $(".empty-state").addClass("d-block");
                        $(".wishlist-content").hide();

                        $(".wishlist-count").hide();
                    },
                    error: function(xhr, status, error) {
                        alert(error);
                    }
                });
            }
        });


        $(document).on("click", ".add-cart", function() {
            addToCart("{{ route('cart.add') }}", $(this).attr("data-id"));
        })
    });
</script>
@endsection