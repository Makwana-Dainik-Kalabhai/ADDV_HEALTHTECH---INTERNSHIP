@extends("user.layout")

@section("title")
<title>My Profile | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/forms.css", "resources/css/profile.css"])
@endsection

@section("main-content")
<main>
    <section class="profile-section">
        <div class="container">

            <div class="profile-heading">
                <h1>My Profile</h1>
                <p>View your account details and update your information.</p>
            </div>

            <div class="row g-4">

                <!-- Account summary (read-only details) -->
                <aside class="col-lg-4" aria-label="Account summary">
                    <div class="panel profile-summary">
                        @if(isset(Auth::user()->profile_image))
                        <div class="avatar"><img src="/storage/{{ Auth::user()->profile_image }}" alt="{{ Auth::user()->first_name }}"></div>
                        @else
                        <div class="avatar" aria-hidden="true">{{ (Auth::user()->first_name)[0] }}{{ (Auth::user()->last_name)[0] }}</div>
                        @endif
                        <h2 class="profile-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h2>
                        <p class="profile-email">{{ Auth::user()->email }}</p>

                        <div class="badge-row">
                            <span class="badge-vk"><i class="bi bi-person-badge"></i> {{ ucfirst(Auth::user()->role) }}</span>
                            <span class="badge-vk badge-success"><i class="bi bi-check-circle"></i> {{ ucfirst(Auth::user()->status) }}</span>
                            {{ (Auth::user()->email_verified_at)?'<span class="badge-vk badge-success"><i class="bi bi-patch-check"></i> Email Verified</span>':''}}
                        </div>

                        <dl class="detail-list">
                            <div>
                                <dt>Role</dt>
                                <dd>{{ ucfirst(Auth::user()->role) }}</dd>
                            </div>
                            <div>
                                <dt>Status</dt>
                                <dd>{{ ucfirst(Auth::user()->status) }}</dd>
                            </div>
                            <div>
                                <dt>Email verified on</dt>
                                <dd>{{ Auth::user()->email_verified_at }}</dd>
                            </div>
                            <div>
                                <dt>Member since</dt>
                                <dd>{{ Auth::user()->created_at }}</dd>
                            </div>
                            <div>
                                <dt>Last updated</dt>
                                <dd>{{ Auth::user()->updated_at }}</dd>
                            </div>
                        </dl>

                        <!-- Account menu -->
                        <nav class="account-menu" aria-label="Account menu">
                            <div class="account-menu-title">My Account</div>
                            <ul class="list-unstyled mb-0">
                                <li>
                                    <button class="profile-menu active">
                                        <i class="bi bi-person"></i><span>My Profile</span>
                                        <span class="menu-end"><i class="bi bi-chevron-right"></i></span>
                                    </button>
                                </li>
                                <li>
                                    <button class="address-menu">
                                        <i class="bi bi-geo-alt"></i><span>Addresses</span>
                                        <span class="menu-end"><i class="bi bi-chevron-right"></i></span>
                                    </button>
                                </li>
                                <li>
                                    <a href="/orders">
                                        <i class="bi bi-box-seam"></i><span>My Orders</span>
                                        <span class="menu-end"><i class="bi bi-chevron-right"></i></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="/wishlist">
                                        <i class="bi bi-heart"></i><span>Wishlist</span>
                                        <span class="menu-end"><i class="bi bi-chevron-right"></i></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="/cart">
                                        <i class="bi bi-bag"></i><span>My Cart</span>
                                        <span class="menu-end"><i class="bi bi-chevron-right"></i></span>
                                    </a>
                                </li>

                                <li class="menu-divider" role="separator"></li>

                                <li>
                                    <a href="/about">
                                        <i class="bi bi-info-circle"></i><span>About Us</span>
                                        <span class="menu-end"><i class="bi bi-chevron-right"></i></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="/contact">
                                        <i class="bi bi-envelope"></i><span>Contact Us</span>
                                        <span class="menu-end"><i class="bi bi-chevron-right"></i></span>
                                    </a>
                                </li>
                            </ul>
                        </nav>

                        <a href="/logout" class="logout-btn"><i class="bi bi-box-arrow-right"></i> Logout</a>
                    </div>
                </aside>

                <!-- Editable forms -->
                <div class="col-lg-8" id="panels">

                    <!-- Panel: My Profile -->
                    <div class="panel-profile account-panel">

                        <!-- Personal information -->
                        <section class="panel" aria-labelledby="personal-title">

                            @if(session("success"))
                            <div class="alert alert-success ps-4 py-2">
                                <li>{{ session("success") }}</li>
                            </div>
                            @endif


                            <h2 class="panel-title" id="personal-title"><i class="bi bi-person-lines-fill"></i> Personal Information</h2>
                            <p class="panel-sub">Update your name, contact details and profile picture.</p>

                            <form action="{{ route('profile.update', Auth::user()->id) }}" method="post" enctype="multipart/form-data">
                                @method("PATCH")
                                <div class="row g-3">

                                    <div class="col-12 form-field">
                                        <label for="profile_image">Profile Image</label>
                                        <div class="image-upload">
                                            <div class="avatar" aria-hidden="true"><img src="/storage/{{ Auth::user()->profile_image }}" alt=""></div>
                                            <div>
                                                <input type="file" id="profile_image" name="profile_image" accept="image/png, image/jpeg, image/webp">
                                                <span class="field-hint">JPG, PNG or WEBP. Max size 2 MB.</span>
                                            </div>
                                        </div>
                                        @error("profile_image")
                                        <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6 form-field">
                                        <label for="first_name">First Name</label>
                                        <div class="input-wrap">
                                            <i class="bi bi-person"></i>
                                            <input type="text" id="first_name" name="first_name" value="{{ Auth::user()->first_name }}" maxlength="100" autocomplete="given-name" required />
                                            @error("first_name")
                                            <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6 form-field">
                                        <label for="last_name">Last Name</label>
                                        <div class="input-wrap">
                                            <i class="bi bi-person"></i>
                                            <input type="text" id="last_name" name="last_name" value="{{ Auth::user()->last_name }}" maxlength="100" autocomplete="family-name" required />
                                            @error("last_name")
                                            <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12 form-field">
                                        <label for="email">Email Address</label>
                                        <div class="input-wrap">
                                            <i class="bi bi-envelope"></i>
                                            <input type="email" id="email" name="email" value="{{ Auth::user()->email }}" maxlength="150" autocomplete="email" required disabled />
                                        </div>
                                    </div>
                                    <div class="col-12 form-field">
                                        <label for="phone">Phone Number</label>
                                        <div class="input-wrap">
                                            <i class="bi bi-telephone"></i>
                                            <input type="tel" id="phone" name="phone" value="{{ Auth::user()->phone }}" maxlength="15" autocomplete="tel" required />
                                            @error("phone")
                                            <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-vk btn-primary-vk"><i class="bi bi-check2-circle"></i> Save Changes</button>
                                    <button type="reset" class="btn-vk btn-light-vk">Cancel</button>
                                </div>
                            </form>
                        </section>

                        <!-- Change password -->
                        <section class="panel" aria-labelledby="password-title">
                            <h2 class="panel-title" id="password-title"><i class="bi bi-shield-lock"></i> Change Password</h2>
                            <p class="panel-sub">Use at least 8 characters for your new password.</p>

                            <form action="{{ route("profile.update.password", Auth::user()->id) }}" method="post">
                                @csrf
                                @method("PATCH")
                                <div class="row g-3">
                                    <div class="col-12 form-field">
                                        <label for="current_password">Current Password</label>
                                        <div class="input-wrap">
                                            <i class="bi bi-lock"></i>
                                            <input type="password" id="current_password" name="current_password" placeholder="Enter current password" autocomplete="current-password" required />
                                        </div>
                                        @error("current_password")
                                        <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col-12 form-field">
                                        <label for="password">New Password</label>
                                        <div class="input-wrap">
                                            <i class="bi bi-key"></i>
                                            <input type="password" id="password" name="password" placeholder="Minimum 8 characters" minlength="8" autocomplete="new-password" required />
                                        </div>
                                        @error("password")
                                        <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn-vk btn-primary-vk"><i class="bi bi-arrow-repeat"></i> Update Password</button>
                                </div>
                            </form>
                        </section>

                    </div><!-- /#panel-profile -->

                    <!-- Panel: Addresses -->
                    <div class="panel-addresses account-panel hidden">
                        <section class="panel" aria-labelledby="addr-title">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                                <div>
                                    <h2 class="panel-title" id="addr-title"><i class="bi bi-geo-alt"></i> My Addresses</h2>
                                    <p class="panel-sub mb-0">Manage the addresses where your orders are delivered.</p>
                                </div>
                                <button type="button" id="addAddressBtn" class="btn-vk btn-primary-vk btn-sm-vk add-new-address"><i class="bi bi-plus-lg"></i> Add New Address</button>
                            </div>

                            <!-- Saved addresses -->
                            <div class="row g-3" id="addressList">
                            </div>

                            <!-- Empty state -->
                            <div id="noAddress" class="address-empty text-center d-none">
                                <div class="empty-icon-sm"><i class="bi bi-geo-alt"></i></div>
                                <h3 class="h5">No addresses saved yet</h3>
                                <p class="text-secondary">Add a delivery address to make checkout faster.</p>
                                <button type="button" id="emptyAddBtn" class="btn-vk btn-primary-vk"><i class="bi bi-plus-lg"></i> Add Address</button>
                            </div>
                        </section>
                    </div><!-- /#panel-addresses -->

                </div>
            </div>
        </div>
    </section>
</main>

<!-- Add / edit address modal (Bootstrap) -->
<div class="modal fade scroll-auto" id="addressModal" tabindex="0" aria-labelledby="addressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5" id="addressModalLabel">Add New Address</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="address-form add-new-address-form" novalidate style="overflow-y: auto;">
                <input type="text" class="address-id" name="address_id" hidden />

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-sm-6 form-field">
                            <label for="full_name">Full Name</label>
                            <div class="input-wrap">
                                <i class="bi bi-person"></i>
                                <input type="text" id="full_name" name="full_name" placeholder="Receiver's full name" maxlength="100" autocomplete="name" required>
                            </div>
                            <p class="text-danger fg-danger text-sm px-2 py-1 error error-full_name"></p>
                        </div>

                        <div class="col-sm-6 form-field">
                            <label for="phone">Phone Number</label>
                            <div class="input-wrap">
                                <i class="bi bi-telephone"></i>
                                <input type="tel" id="phone" name="phone" placeholder="+91 98765 43210" maxlength="15" pattern="[0-9+]{7,15}" autocomplete="tel" required>
                            </div>
                            <p class="text-danger fg-danger text-sm px-2 py-1 error error-phone"></p>
                        </div>

                        <div class="col-12 form-field">
                            <label for="address">Address</label>
                            <div class="input-wrap is-textarea">
                                <i class="bi bi-house-door"></i>
                                <textarea id="address" name="address" rows="3" placeholder="House / flat no., building, street, landmark" minlength="10" maxlength="255" required style="min-height: 100px"></textarea>
                            </div>
                            <p class="text-danger fg-danger text-sm px-2 py-1 error error-address"></p>
                        </div>

                        <div class="col-sm-6 form-field">
                            <label for="city">City</label>
                            <div class="input-wrap">
                                <i class="bi bi-buildings"></i>
                                <input type="text" id="city" name="city" placeholder="City" maxlength="100" autocomplete="address-level2" required>
                            </div>
                            <p class="text-danger fg-danger text-sm px-2 py-1 error error-city"></p>
                        </div>

                        <div class="col-sm-6 form-field">
                            <label for="state">State</label>
                            <div class="input-wrap">
                                <i class="bi bi-map"></i>
                                <input type="text" id="state" name="state" placeholder="State" maxlength="100" autocomplete="address-level1" required>
                            </div>
                            <p class="text-danger fg-danger text-sm px-2 py-1 error error-state"></p>
                        </div>

                        <div class="col-sm-6 form-field">
                            <label for="pincode">Pincode</label>
                            <div class="input-wrap">
                                <i class="bi bi-pin-map"></i>
                                <input type="text" id="pincode" name="pincode" placeholder="6-digit pincode" maxlength="6" inputmode="numeric" pattern="[1-9][0-9]{5}" autocomplete="postal-code" required>
                            </div>
                            <p class="text-danger fg-danger text-sm px-2 py-1 error error-pincode"></p>
                        </div>

                        <div class="col-sm-6 form-field">
                            <label id="typeLabel">Address Type</label>
                            <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-labelledby="typeLabel">
                                <input type="radio" class="btn-check home-radio" name="address_type" id="type-home" value="home" checked>
                                <label class="type-pill" for="type-home"><i class="bi bi-house"></i> Home</label>
                                <input type="radio" class="btn-check office-radio" name="address_type" id="type-office" value="office">
                                <label class="type-pill" for="type-office"><i class="bi bi-briefcase"></i> Office</label>
                                <input type="radio" class="btn-check other-radio" name="address_type" id="type-other" value="other">
                                <label class="type-pill" for="type-other"><i class="bi bi-geo-alt"></i> Other</label>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn-vk btn-light-vk btn-sm-vk" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="saveAddressBtn" class="btn-vk btn-primary-vk btn-sm-vk"><i class="bi bi-check2-circle"></i> Save Address</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection



@section("script")
<script>
    var addressModal = new bootstrap.Modal($('#addressModal')[0]);


    const updateAddressList = async (res) => {
        if (res.length <= 0) {
            $("#addressList").hide();
            $("#noAddress").show();

            return;
        }

        $("#noAddress").hide();
        $("#addressList").show().empty();
        res.map((ele) => {
            $("#addressList").append(`
            <div class="col-md-6 address-item">
                <article class="address-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge rounded-pill address-type type-home">
                        ${(ele.address_type=="home")?'<i class="bi bi-house"></i>':((ele.address_type=="office")?'<i class="bi bi-briefcase"></i>':'<i class="bi bi-geo-alt"></i>')} ${ele.address_type}</span>
                        <div class="address-actions">
                            <button type="button" class="icon-action edit-address" data-id="${ele.id}" aria-label="Edit address" title="Edit"><i class="bi bi-pencil"></i></button>
                            <button type="button" class="icon-action delete-address" data-id="${ele.id}" aria-label="Delete address" title="Delete"><i class="bi bi-trash3"></i></button>
                        </div>
                    </div>
                    <h3 class="address-name">${ele.full_name}</h3>
                    <p class="address-text">${ele.address}<br>${ele.city}, ${ele.state} – ${ele.pincode}</p>
                    <p class="address-phone"><i class="bi bi-telephone"></i> ${ele.phone}</p>
                </article>
            </div>`);
        });
    }


    const getAddressList = async (route) => {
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

    const updateAddress = async (route, formData) => {
        await $.ajax({
            url: route,
            method: "POST",
            data: formData,
            success: function(res) {
                $(".error").text("");

                if (!res.status) {
                    Object.entries(res.error).map((ele) => {
                        $(`.error-${ele[0]}`).text(ele[1]);
                    });
                } else {
                    updateAddressList(res.addresses);
                    addressModal.hide();
                }

            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
                addressModal.hide();

            }
        });

        $("#saveAddressBtn").html(`<i class="bi bi-check2-circle"></i> Save Address`);
    }

    const getOneAddress = async (address_id, route) => {
        await $.ajax({
            url: route,
            method: "POST",
            data: {
                address_id
            },
            success: function(res) {
                Object.entries(res).map((ele) => {
                    $(`[name='${ele[0]}']`).val(ele[1]);

                    if (ele[0] == "address_type") $(`.${ele[1]}-radio`).prop("checked", true);
                });

                addressModal.show();
            },
            error: function(xhr, status, error) {
                showToast(error, "danger");
            }
        });
    }

    $(document).ready(function() {

        $(".profile-menu").click(function() {
            $(".account-menu button").removeClass("active");
            $(this).addClass("active");
            $(".panel-profile").show();
            $(".panel-addresses").hide();
        });
        $(".address-menu").click(function() {
            getAddressList("{{ route('addresses.list') }}");

            $(".account-menu button").removeClass("active");
            $(this).addClass("active");
            $(".panel-profile").hide();
            $(".panel-addresses").show();
        });


        $(".add-new-address").click(function() {
            $(".address-form").removeClass("edit-address-form");
            $(".address-form").addClass("add-new-address-form");

            $("input").val("");

            addressModal.show();
        });

        $(".add-new-address-form").submit(function(e) {
            e.preventDefault();
            $("#saveAddressBtn").html(`<div class="spinner-border" style="width: 1rem; height: 1rem;" role="status">
              <span class="visually-hidden">Loading…</span>
            </div> Save Address`);

            updateAddress("{{ route('addresses.update') }}", $(this).serializeArray());
        });

        $(".edit-address-form").submit(function(e) {
            e.preventDefault();

            $("#saveAddressBtn").html(`<div class="spinner-border" style="width: 1rem; height: 1rem;" role="status">
              <span class="visually-hidden">Loading…</span>
            </div> Save Address`);

            updateAddress("{{ route('addresses.update') }}", $(this).serializeArray());
        });

        $(document).on("click", ".edit-address", function() {
            $(".address-form").removeClass("add-new-address-form");
            $(".address-form").addClass("edit-address-form");

            let address_id = $(this).attr("data-id");

            $(".address-id").val(address_id);

            getOneAddress(address_id, "{{ route('addresses.get') }}");
        });

        $(document).on("click", ".delete-address", function() {
            confirm(`Are you sure to delete address?:`);
        });
    });
</script>
@endsection