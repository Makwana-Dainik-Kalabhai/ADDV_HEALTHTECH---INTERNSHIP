<div class="sidebar-col">
    <aside class="offcanvas-lg offcanvas-start sidebar-offcanvas" tabindex="-1" id="adminSidebar" aria-label="Admin menu">
        <div class="sidebar-inner">

            <div class="d-flex align-items-center justify-content-between mb-4 px-2">
                <a href="/admin" class="sidebar-brand">
                    <span class="brand-icon"><i class="bi bi-lightning-charge-fill"></i></span>
                    <span>Volt<b>Kart</b> <small>Admin</small></span>
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
            </div>

            <nav class="flex-grow-1" aria-label="Admin navigation">
                <div class="side-label">Main</div>
                <a href="/admin" class="side-link {{ $active('admin') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

                <div class="side-label">Catalog</div>
                <a href="/admin/products" class="side-link {{ $active('admin/products') }}"><i class="bi bi-box-seam"></i> Products</a>
                <a href="/admin/categories" class="side-link {{ $active('admin/categories*') }}"><i class="bi bi-grid"></i> Categories</a>

                <div class="side-label">Sales</div>
                <a href="/admin/orders" class="side-link {{ $active('admin/orders*') }}">
                    <i class="bi bi-bag-check"></i> Orders
                    @if($pendingOrders > 0)<span class="side-badge">{{ $pendingOrders }}</span>@endif
                </a>
                <a href="/admin/payments" class="side-link {{ $active('admin/payments*') }}"><i class="bi bi-credit-card-2-front"></i> Payments</a>

                <div class="side-label">People</div>
                <a href="/admin/customers" class="side-link {{ $active('admin/customers*') }}"><i class="bi bi-people"></i> Customers</a>

                <div class="side-label">System</div>
                <a href="/admin/settings" class="side-link {{ $active('admin/settings*') }}"><i class="bi bi-gear"></i> Settings</a>
            </nav>

            <div class="sidebar-foot">
                <a href="/" class="side-link"><i class="bi bi-shop"></i> View Store</a>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="side-link w-100 text-start border-0 bg-transparent"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </div>
    </aside>
</div>