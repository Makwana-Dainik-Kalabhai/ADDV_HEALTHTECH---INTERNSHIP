@vite("resources/css/search.css")

<header class="site-header">
    <div class="container">
        <nav class="nav-wrap" aria-label="Main navigation">
            <a href="/" class="brand" aria-label="VoltKart home">
                <span class="brand-icon"><i class="bi bi-lightning-charge-fill"></i></span>Volt<span>Kart</span>
            </a>

            <input type="checkbox" id="nav-toggle" class="nav-toggle-input" aria-label="Toggle menu">
            <label for="nav-toggle" class="nav-toggle" title="Menu"><i class="bi bi-list"></i></label>

            <div class="nav-menu">
                <ul class="nav-links">
                    <li><a href="/" class="{{ request()->is("index")?"active":"" }}">Home</a></li>
                    <li><a href="/shop" class="{{ request()->is("shop")?"active":"" }}">Shop</a></li>
                    <li><a href="/categories" class="{{ request()->is("categories")?"active":"" }}">Categories</a></li>
                    <li><a href="/about" class="{{ request()->is("about")?"active":"" }}">About</a></li>
                    <li><a href="/contact" class="{{ request()->is("contact")?"active":"" }}">Contact</a></li>
                    @if(Auth::check())
                    <li><a href="/orders" class="{{ request()->is("orders")?"active":"" }}">Orders</a></li>
                    @endif
                </ul>

                {{-- Search box + dropdown (styles: search-dropdown.css, behaviour: search.js) --}}
                <div class="search-box">
                    <form class="search-form" role="search" action="/shop">
                        <input type="search" id="searchInput" name="search" placeholder="Search phones, laptops, headphones…" aria-label="Search products" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="searchResults" aria-autocomplete="list">
                        <button type="submit" aria-label="Search"><i class="bi bi-search"></i></button>
                    </form>

                    {{-- Dummy items: shown when the input is focused. search.js replaces them with AJAX results while typing. --}}
                    <div id="searchResults" class="search-results" role="listbox" aria-label="Search suggestions">
                        <div class="search-label">Popular products</div>

                        <a class="search-footer" href="/shop">View all products <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="nav-icons">
                <input type="hidden" class="user-loggged-in-or-not" value="{{ Auth::check() }}" />
                @if(Auth::check())
                <a href="/profile" class="icon-btn" aria-label="My account"><i class="bi bi-person"></i></a>
                <a href="/wishlist" class="icon-btn" aria-label="Wishlist"><i class="bi bi-heart"></i><span class="badge-count wishlist-count"></span></a>
                <a href="/cart" class="icon-btn" aria-label="Shopping cart"><i class="bi bi-bag"></i><span class="badge-count cart-count"></span></a>
                @else
                <a href="/register" class="fw-bold">Register</a>
                <a href="/login" class="fw-bold px-3 py-1 bg-black text-white border rounded-3">Login</a>
                @endif
            </div>
        </nav>
    </div>
</header>


<script>
    function updateSearchList(res) {
        $(".search-results").empty();

        $(".search-results").append(`<div class="search-label">Popular products</div>`);
        res.map((ele) => {
            $(".search-results").append(`
                    <a class="search-item" role="option" href="/product-details/${ele.id}">
                        <img src="${ele.image}" alt="" width="52" height="52">
                        <span class="search-info">
                            <span class="search-name">${ele.name}</span>
                            <span class="search-cat">${ele.category.name}</span>
                        </span>
                        <span class="search-price">₹${ele.discount_price}</span>
                    </a>
                `);
        });
        $(".search-results").append(`<a class="search-footer" href="/shop">View all products <i class="bi bi-arrow-right"></i></a>`);
    }

    const getWishlistCount = async (route) => {
        await $.ajax({
            url: route,
            method: "GET",
            success: function(res) {
                if (res > 0) {
                    $(".wishlist-count").show();
                    $(".wishlist-count").text(res);
                } else
                    $(".wishlist-count").hide();
            }
        });
    }

    const getCartCount = async (route) => {
        await $.ajax({
            url: route,
            method: "GET",
            success: function(res) {
                if (res > 0) {
                    $(".cart-count").show();
                    $(".cart-count").text(res);
                } else
                    $(".cart-count").hide();
            }
        });
    }


    $(document).ready(async function() {
        $("#searchInput").keyup(async function(e) {
            await $.ajax({
                url: "{{ route('products.search') }}",
                method: "POST",
                data: {
                    search: $(this).val()
                },
                success: function(res) {
                    updateSearchList(res);
                }
            });
        });

        if ($(".user-loggged-in-or-not").val()) {
            getWishlistCount("{{ route('wishlist.count') }}");

            getCartCount("{{ route('cart.count') }}");
        }
    });
</script>