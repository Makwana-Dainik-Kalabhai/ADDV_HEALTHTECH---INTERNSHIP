<header class="admin-topbar sticky-top d-flex align-items-center gap-2 gap-md-3 px-3 px-lg-4 py-2">
    <button class="btn btn-light border d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open menu">
        <i class="bi bi-list fs-5"></i>
    </button>

    <form class="topbar-search d-none d-md-flex flex-grow-1" role="search" action="/admin/orders" method="GET">
        <div class="input-group">
            <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
            <input type="search" name="q" class="form-control bg-light border-0" placeholder="Search orders, products, customers…" aria-label="Search">
        </div>
    </form>

    <div class="ms-auto d-flex align-items-center gap-1 gap-md-2">
        <!-- Notifications -->
        <div class="dropdown">
            <button class="topbar-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <i class="bi bi-bell"></i>
                @if($pendingOrders > 0)<span class="dot"></span>@endif
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0 notif-menu">
                <div class="px-3 py-2 border-bottom fw-semibold">Notifications</div>
                <a href="/admin/orders" class="dropdown-item d-flex gap-2 py-2">
                    <i class="bi bi-bag-plus text-primary mt-1"></i>
                    <span class="small">{{ $pendingOrders }} order(s) waiting to be processed</span>
                </a>
                <a href="/admin/products" class="dropdown-item d-flex gap-2 py-2">
                    <i class="bi bi-exclamation-triangle text-warning mt-1"></i>
                    <span class="small">Some products are low in stock</span>
                </a>
            </div>
        </div>

        <!-- Profile -->
        <div class="dropdown">
            <button class="d-flex align-items-center gap-2 border-0 bg-transparent p-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar">{{ $initials }}</span>
                <span class="d-none d-md-block text-start lh-sm">
                    <span class="d-block fw-semibold small">{{ $adminName }}</span>
                    <small class="text-secondary">Administrator</small>
                </span>
                <i class="bi bi-chevron-down small d-none d-md-block"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item" href="/profile"><i class="bi bi-person me-2"></i>My Profile</a></li>
                <li><a class="dropdown-item" href="/admin/settings"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><a class="dropdown-item" href="/"><i class="bi bi-shop me-2"></i>View Store</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a href="/logout" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
                </li>
            </ul>
        </div>
    </div>
</header>