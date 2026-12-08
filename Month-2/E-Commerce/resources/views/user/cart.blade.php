@extends("user.layout")

@section("title")
<title>Shopping Cart | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/empty-state.css", "resources/css/cart.css"])
@endsection

@section("main-content")
<main>
    <section class="cart-section">
        <div class="container">

            <!-- Heading -->
            <div class="cart-heading mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-2">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Cart</li>
                    </ol>
                </nav>
                <h1>Shopping Cart <small class="fs-6 fw-normal text-secondary" id="cartCount"><span class="items"></span> items</small></h1>
            </div>

            <!-- Cart content (hidden by jQuery when empty) -->
            <div id="cartContent" class="row g-4">

                <!-- Items -->
                <div class="col-lg-8">

                    <!-- Free shipping progress -->
                    <div class="free-ship bg-white border rounded-4 shadow-sm p-3 mb-3">
                        <div class="small mb-2" id="shipText"></div>
                        <div class="progress" role="progressbar" aria-label="Free delivery progress" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" id="shipBar" style="width: 100%"></div>
                        </div>
                    </div>

                    <div class="bg-white border rounded-4 shadow-sm p-3 p-md-4">
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <h2 class="h5 mb-0">Your items</h2>
                            <button type="button" class="btn-vk btn-light-vk btn-sm-vk clear-cart"><i class="bi bi-trash3"></i> Clear Cart</button>
                        </div>

                        <div id="cartList">

                        </div>
                    </div>

                    <!-- Delivery address -->
                    <section id="addressSection" class="bg-white border rounded-4 shadow-sm p-3 p-md-4 mt-3" aria-labelledby="addressTitle">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h2 class="h5 mb-0 d-flex align-items-center gap-2" id="addressTitle">
                                <span class="step-num">1</span> Delivery Address
                            </h2>
                            <a href="/profile" class="small fw-semibold text-decoration-none"><i class="bi bi-plus-lg"></i> Manage addresses</a>
                        </div>

                        <div class="row g-3" id="addressOptions" role="radiogroup" aria-labelledby="addressTitle">
                        </div>

                        <div class="alert alert-warning small mt-3 mb-0 address-warning" hidden role="alert">
                            <i class="bi bi-exclamation-triangle"></i> You haven't saved any address yet. Add one to continue.
                        </div>
                    </section>

                    <div class="mt-3">
                        <a href="/shop" class="btn-vk btn-light-vk"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
                    </div>
                </div>

                <!-- Order summary -->
                <aside class="col-lg-4" aria-label="Order summary">
                    <div class="cart-summary bg-white border rounded-4 shadow-sm p-3 p-md-4">
                        <h2 class="h5 mb-3">Order Summary</h2>

                        <!-- Coupon -->
                        <form id="couponForm" class="coupon-form mb-3" novalidate>
                            <label for="couponInput" class="form-label small fw-semibold mb-1"><i class="bi bi-tag"></i> Have a coupon?</label>
                            <div class="input-group">
                                <input type="text" id="couponInput" class="form-control" placeholder="Enter code (try VOLT25)" autocomplete="off">
                                <button type="submit" class="btn-vk btn-primary-vk btn-sm-vk rounded-start-0">Apply</button>
                            </div>
                            <div id="couponMsg" class="small text-danger mt-1" role="alert"></div>
                        </form>

                        <!-- Totals -->
                        <dl class="mb-0">
                            <div class="d-flex justify-content-between mb-2">
                                <dt class="fw-normal text-secondary" id="sumLabel">Price (<span class="items"></span> items)</dt>
                                <dd class="mb-0" id="sumMrp">₹<span class="price"></span></dd>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <dt class="fw-normal text-secondary">Discount</dt>
                                <dd class="mb-0 text-success" id="sumDiscount">− ₹<span class="discount"></span></dd>
                            </div>
                            <div id="couponRow" class="d-flex justify-content-between align-items-center mb-2 d-none">
                                <dt class="fw-normal text-secondary d-flex align-items-center gap-2">
                                    Coupon <span class="badge coupon-chip" id="couponCode">VOLT25</span>
                                    <button type="button" id="removeCoupon" class="btn btn-link btn-sm p-0 text-danger" aria-label="Remove coupon"><i class="bi bi-x-circle"></i></button>
                                </dt>
                                <dd class="mb-0 text-success" id="sumCoupon">− ₹0</dd>
                            </div>
                            <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                                <dt class="fw-normal text-secondary">Delivery</dt>
                                <dd class="mb-0" id="sumShipping"><span class="text-success fw-semibold delivery"></span></dd>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <dt class="fw-bold">Total Amount</dt>
                                <dd class="mb-0 summary-total" id="sumTotal">₹<span class="total"></span></dd>
                            </div>
                        </dl>

                        <div id="savedBox" class="alert alert-success small py-2 mb-3">
                            <i class="bi bi-piggy-bank"></i> You will save <strong id="sumSaved">₹<span class="discount"></span></strong> on this order
                        </div>

                        <button type="button" id="checkoutBtn" class="btn-vk btn-primary-vk w-100 py-3">
                            <i class="bi bi-lock"></i> <span id="checkoutLabel">Pay Securely</span>
                        </button>


                        <div class="text-center mt-3">
                            <p class="small text-secondary mb-2"><i class="bi bi-shield-check text-success"></i> Safe and secure payments. 10-day easy returns.</p>
                            <div class="pay-icons d-flex justify-content-center gap-3" aria-label="Accepted payment methods">
                                <i class="bi bi-credit-card-2-front" title="Card"></i>
                                <i class="bi bi-paypal" title="PayPal"></i>
                                <i class="bi bi-google" title="Google Pay"></i>
                                <i class="bi bi-apple" title="Apple Pay"></i>
                                <i class="bi bi-bank" title="Net Banking"></i>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

            <!-- Empty state -->
            <div id="emptyState" class="empty-state empty-cart card-vk">
                <div class="empty-icon"><i class="bi bi-bag-x"></i></div>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added anything yet. Explore our latest gadgets and find something you'll love.</p>

                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    <a href="/shop" class="btn-vk btn-primary-vk"><i class="bi bi-shop"></i> Start Shopping</a>
                    <a href="/wishlist" class="btn-vk btn-light-vk"><i class="bi bi-heart"></i> View Wishlist</a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@section("script")
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    $("#emptyState").hide();

    const updateProductList = (res) => {
        let price = 0,
            discout = 0,
            total = 0;

        if (res.length <= 0) {
            $("#cartContent").hide();
            $("#emptyState").show();
            $(".cart-count").hide();
        } else {
            $("#cartContent").show();
            $("#emptyState").hide();

            if (res.length > 1) {
                $(".cart-count").show();
                $(".cart-count").text(res.length);
            }
        }

        $("#cartList").empty();

        res.map((ele) => {
            price += ele.product.price * ele.quantity;
            discout += (ele.product.price - ele.product.discount_price) * ele.quantity;
            total += ele.product.discount_price * ele.quantity;


            $("#cartList").append(`
                <article class="cart-item d-flex gap-3 pb-3 mb-3 border-bottom product-${ele.id}">
                    <a href="/product-details/${ele.product.id}" class="flex-shrink-0">
                        <img class="cart-thumb" src="${ele.product.image}" alt="${ele.product.name}" loading="lazy">
                    </a>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="small text-uppercase fw-semibold text-secondary">${ele.product.category.name}</span>
                                <h3 class="h6 mb-1"><a href="/product-details/${ele.product.id}" class="item-name text-reset text-decoration-none">${ele.product.name}</a></h3>
                                <span class="small text-${ele.product.stock>0?"success":"danger"}">
                                    ${(ele.product.stock)? '<i class="bi bi-check-circle"></i>&ensp;In Stock'
                                    :'<i class="bi bi-bag-x"></i>&ensp;Out of Stock'}
                                </span>
                            </div>
                            <button type="button" class="remove-item btn btn-light rounded-circle" data-id="${ele.id}"><i class="bi bi-x-lg"></i></button>
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-3">
                            <div class="input-group cart-qty">
                                <button type="button" class="qty-minus btn" data-id="${ele.id}"><i class="bi bi-dash"></i></button>
                                <input type="text" class="qty-input form-control text-center" value="${ele.quantity}" min="1" max="${ele.product.stock}" readonly />
                                <button type="button" class="qty-plus btn" data-id="${ele.id}"><i class="bi bi-plus"></i></button>
                            </div>
                            <div class="text-end">
                                <div class="line-total fw-bold fs-5">₹${ele.product.discount_price}</div>
                                <div class="line-mrp small text-secondary text-decoration-line-through">₹${ele.product.price}</div>
                            </div>
                        </div>
                        <button type="button" class="save-later btn btn-link mt-2" data-id="${ele.product.id}"><i class="bi bi-heart"></i> Save for later</button>
                    </div>
                </article>
            `);
        });

        $(".items").text(res.length);
        $(".price").text(price);
        $(".discount").text(discout);
        $(".total").text(total);

        if (total > 5000) $(".delivery").text("Free");
        else $(".delivery").text("+ 500");
    }


    const updateAddressList = async (res) => {
        let typeIcons = {
            'home': 'bi-house',
            'work': 'bi-briefcase',
            'other': 'bi-geo-alt'
        };
        if (res.length <= 0) {
            $("#addressOptions").hide();
            $(".address-warning").show();

            return;
        }

        $(".address-warning").hide();
        $("#addressOptions").show().empty();
        res.map((ele, ind) => {
            $("#addressOptions").append(`
            <div class="col-md-6 address-card" data-id="${ele.id}">
                <input type="radio" class="btn-check" id="address_id" name="address_id" value="${ele.id}" ${(ind==0)?"checked":""}>
                <label class="address-option" for="address-${ele.id }">
                    <span class="address-check"><i class="bi bi-check-lg"></i></span>
                    <span class="badge rounded-pill address-type type-${ele.address_type }}">
                        <i class="bi ${typeIcons[ele.address_type] ?? 'bi-geo-alt' }"></i> ${ele.address_type }
                    </span>
                    <strong class="address-name">${ele.full_name }</strong>
                    <span class="address-text">${ele.address }<br>${ele.city }, ${ele.state } – ${ele.pincode }</span>
                    <span class="address-phone"><i class="bi bi-telephone"></i> ${ele.phone }</span>
                </label>
            </div>`);
        });
    }



    const getAllCartProducts = async (route) => {
        $("#cartList").empty().append(`
        <div class="w-100 d-flex justify-content-center">
            <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
              <span class="visually-hidden">Loading…</span>
            </div>
        </div>
        `);

        await $.ajax({
            url: route,
            method: "GET",
            success: function(res) {
                updateProductList(res);
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }

    const getAddressList = async (route) => {
        $("#addressOptions").empty().append(`
        <div class="w-100 d-flex justify-content-center">
            <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
              <span class="visually-hidden">Loading…</span>
            </div>
        </div>
        `);

        await $.ajax({
            url: route,
            method: "GET",
            success: function(res) {
                updateAddressList(res);
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }


    const clearCart = async (route) => {
        await $.ajax({
            url: route,
            method: "GET",
            success: function(res) {
                if (res && res.status) {
                    $("#cartContent").hide();
                    $("#emptyState").show();
                    $(".cart-count").hide();
                } else {
                    showToast(error, "danger");
                }
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }



    const updateWishlist = async (parent, route, product_id) => {
        await $.ajax({
            url: `${route}`,
            method: "POST",
            data: {
                product_id
            },
            success: function(res) {
                if (res && res.status) {
                    parent.remove();

                    if (res.wishlistCount > 0) {
                        $(".wishlist-count").show();
                        $(".wishlist-count").text(res.wishlistCount);
                    } else
                        $(".wishlist-count").hide();

                    updateProductList(res.cart);
                }
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }



    const deleteCart = async (parent, route, cart_id) => {
        await $.ajax({
            url: route,
            method: "POST",
            data: {
                cart_id
            },
            success: function(res) {
                parent.remove();

                updateProductList(res);
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }



    const updateCart = async (route, cart_id, quantity, quantityInput) => {
        await $.ajax({
            url: route,
            method: "POST",
            data: {
                cart_id,
                quantity
            },
            success: function(res) {
                quantityInput.val(quantity);
                console.log(res);
                updateProductList(res);
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }



    const verifyPayment = (response) => {

        $.ajax({

            url: "{{ route('payment.verify') }}",

            method: "POST",

            data: {

                razorpay_payment_id: response.razorpay_payment_id,

                razorpay_order_id: response.razorpay_order_id,

                razorpay_signature: response.razorpay_signature

            },

            success: function(res) {

                if (res.status) {

                    window.location.href = res.redirect;

                } else {

                    alert(res.message);

                }

            },

            error: function(xhr) {

                alert(
                    xhr.responseJSON?.message ||
                    "Payment verification failed!"
                );

            }

        });

    }


    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        getAllCartProducts("{{ route('cart.list') }}");
        getAddressList("{{ route('addresses.list') }}");

        $(".clear-cart").click(function() {
            if (confirm("Are you sure to clear cart?")) {
                clearCart("{{ route('cart.clear') }}");
            }
        });

        $(document).on("click", ".save-later", function() {
            updateWishlist($(this).parentsUntil("#cartList"), "{{ route('wishlist.cart.update') }}", $(this).attr("data-id"));
        });

        $(document).on("click", ".remove-item", function() {
            deleteCart($(this).parentsUntil("#cartList"), "{{ route('cart.delete') }}", $(this).attr("data-id"));
        });

        $(document).on("click", ".qty-minus", function() {
            let cart_id = $(this).attr("data-id");
            let quantity = Number.parseInt($(this).siblings(".qty-input").val());
            let quantityInput = $(this).siblings(".qty-input");

            if (quantity > 1)
                updateCart("{{ route('cart.update') }}", cart_id, quantity - 1, quantityInput);
        });

        $(document).on("click", ".qty-plus", function() {
            let cart_id = $(this).attr("data-id");
            let maxQuantity = Number.parseInt($(this).siblings(".qty-input").attr("max"));
            let quantity = Number.parseInt($(this).siblings(".qty-input").val());
            let quantityInput = $(this).siblings(".qty-input");

            if ((quantity < 5) && (quantity < maxQuantity))
                updateCart("{{ route('cart.update') }}", cart_id, quantity + 1, quantityInput);
        });

        $(document).on("click", ".address-card", function() {
            $(this).children("input[name='address_id']").prop("checked", true);
        });


        /* ---- Checkout: needs a delivery address + a payment method ---- */

        $("#checkoutBtn").on("click", async function(e) {
            e.preventDefault();

            const address_id = $("input[name='address_id']:checked").val();

            // Check Razorpay SDK
            if (typeof Razorpay === "undefined") {
                showToast("Payment gateway is not loaded. Please refresh the page.", "danger");
                return;
            }

            const $btn = $(this);
            $btn.prop("disabled", true);

            await $.ajax({
                url: "{{ route('payment.create') }}",
                method: "POST",
                dataType: "json",
                data: {
                    address_id: address_id
                },
                success: function(res) {
                    if (!res.status) {
                        showToast(res.message || "Unable to create payment", "danger");
                        return;
                    }
                    // Razorpay configuration
                    const options = {
                        key: res.key,
                        amount: res.amount,
                        currency: res.currency,
                        name: "Volt Kart",
                        description: "Order Payment",
                        order_id: res.razorpay_order_id,
                        prefill: {
                            name: res.name,
                            email: res.email,
                            contact: res.phone
                        },
                        theme: {
                            color: "#4f46e5"
                        },
                        handler: function(response) {

                            // Verify payment on Laravel server
                            verifyPayment(response);
                        },
                        modal: {
                            ondismiss: function() {
                                showToast("Payment cancelled!", "warning");
                            }
                        }
                    };

                    const razorpay = new Razorpay(options);
                    razorpay.on("payment.failed", function(response) {
                        console.error("Payment failed:", response.error);
                        showToast(
                            response.error.description || "Payment failed!",
                            "danger"
                        );
                    });
                    razorpay.open();
                },
                error: function(xhr) {
                    console.error("Payment creation error:", xhr.responseText);
                    showToast(
                        xhr.responseJSON?.message || "Something went wrong!",
                        "danger"
                    );
                },
                complete: function() {
                    $btn.prop("disabled", false);
                }
            });
        });
    });
</script>
@endsection