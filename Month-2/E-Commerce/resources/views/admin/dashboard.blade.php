@extends('admin.layout')

@section('title', 'Dashboard')

@section("styles")
@vite(["resources/css/admin/dashboard.css"])
@endsection

@section('main-content')
@php
$hour = now()->hour;
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening' );

    $stats ??=[];
    $cards=[
    ['Total Revenue', '₹' . number_format($total_revenue), data_get($stats, 'revenue_change' , 12.5), 'bi-currency-rupee' , 'primary' ],
    ['Total Orders', number_format($total_orders), data_get($stats, 'orders_change' , 8.2), 'bi-bag-check' , 'success' ],
    ['Customers', number_format($total_customers), data_get($stats, 'customers_change' , 5.4), 'bi-people' , 'info' ],
    ['Products', number_format($total_products), data_get($stats, 'products_change' , -1.2), 'bi-box-seam' , 'warning' ],
    ];

    $topProducts ??= [
    ['name' => 'Nova X Pro 256GB', 'category' => ['name' => 'Smartphones'], 'sold' => 148, 'revenue' => 7102000],
    ['name' => 'AirPulse TWS Earbuds', 'category' => ['name' => 'Headphones'], 'sold' => 312, 'revenue' => 779688],
    ['name' => 'AeroBook Air 14"', 'category' => ['name' => 'Laptops'], 'sold' => 64, 'revenue' => 5439360],
    ['name' => 'PulseFit Watch S3', 'category' => ['name' => 'Smartwatches'], 'sold' => 121, 'revenue' => 846879],
    ];

    $statusCounts ??= ['Pending' => $orders->where("order_status", "placed")->count(), 'Processing' => 22, 'Shipped' => 18, 'Delivered' => 96, 'Cancelled' => 6];

    $statusBadge = [
    'pending' => 'bg-warning-subtle text-warning-emphasis', 'processing' => 'bg-primary-subtle text-primary-emphasis',
    'shipped' => 'bg-info-subtle text-info-emphasis', 'delivered' => 'bg-success-subtle text-success-emphasis',
    'cancelled' => 'bg-danger-subtle text-danger-emphasis',
    ];
    $payBadge = [
    'pending' => 'bg-warning-subtle text-warning-emphasis', 'paid' => 'bg-success-subtle text-success-emphasis',
    'failed' => 'bg-danger-subtle text-danger-emphasis', 'refunded' => 'bg-secondary-subtle text-secondary-emphasis',
    ];
    @endphp

    <!-- Heading + quick actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $greeting }}, {{ Auth::user()->first_name ?? 'Admin' }} 👋</h1>
            <p class="text-secondary mb-0"><i class="bi bi-calendar3"></i> {{ now()->format('l, d F Y') }} — here's what's happening in your store.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="/admin/products/add" class="btn-vk btn-primary-vk btn-sm-vk"><i class="bi bi-plus-lg"></i> Add Product</a>
            <a href="/admin/categories/add" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-grid"></i> Add Category</a>
        </div>
    </div>

    <!-- Stat cards -->
    <div class="row g-3 g-xl-4 mb-4">
        @foreach($cards as [$label, $value, $change, $icon, $tone])
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 stat-card h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-secondary small fw-medium">{{ $label }}</div>
                            <div class="stat-value">{{ $value }}</div>
                        </div>
                        <span class="stat-icon ic-{{ $tone }}"><i class="bi {{ $icon }}"></i></span>
                    </div>
                    <div class="mt-3 small">
                        <span class="trend {{ $change >= 0 ? 'up' : 'down' }}">
                            <i class="bi bi-arrow-{{ $change >= 0 ? 'up' : 'down' }}-right"></i> {{ abs($change) }}%
                        </span>
                        <span class="text-secondary ms-1">vs last month</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Recent orders -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Recent Orders</h2>
                <a href="/admin/orders" class="small fw-semibold text-decoration-none">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle admin-table mb-0">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th class="d-none d-md-table-cell">Date</th>
                            <th>Amount</th>
                            <th class="d-none d-lg-table-cell">Payment</th>
                            <th>Status</th>
                            <th class="text-end"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders->take(7) as $order)
                        @php
                        $status = strtolower(data_get($order, 'order_status', 'pending'));
                        $pay = strtolower(data_get($order, 'payment_status', 'pending'));
                        $name = trim(data_get($order, 'user.first_name', '') . ' ' . data_get($order, 'user.last_name', ''));
                        @endphp
                        <tr>
                            <td class="fw-semibold">#{{ data_get($order, 'order_number') }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="avatar avatar-sm">{{ strtoupper(substr($name ?: 'C', 0, 1)) }}</span>
                                    <span>{{ $name ?: 'Customer' }}</span>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell text-secondary">{{ \Carbon\Carbon::parse(data_get($order, 'created_at'))->format('d M, h:i A') }}</td>
                            <td class="fw-semibold">₹{{ number_format(data_get($order, 'total_amount'), 2) }}</td>
                            <td class="d-none d-lg-table-cell"><span class="badge rounded-pill {{ $payBadge[$pay] ?? 'bg-secondary-subtle text-secondary-emphasis' }}">{{ ucfirst($pay) }}</span></td>
                            <td><span class="badge rounded-pill {{ $statusBadge[$status] ?? 'bg-secondary-subtle text-secondary-emphasis' }}">{{ ucfirst($status) }}</span></td>
                            <td class="text-end"><a href="/admin/orders/order-details/{{ data_get($order, 'id') }}" class="btn btn-sm btn-light border rounded-circle" aria-label="View order"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Lower row -->
    <div class="row g-3 g-xl-4">

        <!-- Top products -->
        <div class="col-lg-6 col-xl-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Top Selling Products</h2>
                        <a href="/admin/products" class="small fw-semibold text-decoration-none">All <i class="bi bi-arrow-right"></i></a>
                    </div>
                    @foreach($topProducts as $p)
                    <div class="d-flex align-items-center gap-3 {{ $loop->last ? '' : 'pb-3 mb-3 border-bottom' }}">
                        @if(data_get($p, 'image'))
                        <img src="{{ data_get($p, 'image') }}" alt="" class="prod-thumb">
                        @else
                        <span class="prod-thumb prod-thumb-ph"><i class="bi bi-box-seam"></i></span>
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate">{{ data_get($p, 'name') }}</div>
                            <small class="text-secondary">{{ data_get($p, 'category.name') }} · {{ data_get($p, 'sold') }} sold</small>
                        </div>
                        <strong class="text-nowrap">₹{{ number_format(data_get($p, 'revenue')) }}</strong>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Low stock -->
        <div class="col-lg-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0"><i class="bi bi-exclamation-triangle text-warning"></i> Low Stock</h2>
                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">{{ count($products) }} items</span>
                    </div>
                    @foreach($products as $p)
                    @php $stock = data_get($p, 'stock', 0); @endphp
                    <div class="{{ $loop->last ? '' : 'pb-3 mb-3 border-bottom' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <a href="/admin/products/{{ data_get($p, 'id') }}/edit" class="fw-semibold text-reset text-decoration-none text-truncate">{{ data_get($p, 'name') }}</a>
                            <small class="fw-bold {{ $stock <= 2 ? 'text-danger' : 'text-warning-emphasis' }}">{{ $stock }} left</small>
                        </div>
                        <div class="progress" style="height: 6px;" role="progressbar" aria-label="Stock level" aria-valuenow="{{ min($stock * 10, 100) }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar {{ $stock <= 2 ? 'bg-danger' : 'bg-warning' }}" style="width: {{ min($stock * 10, 100) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- New customers -->
        <div class="col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">New Customers</h2>
                        <a href="/admin/customers" class="small fw-semibold text-decoration-none">All <i class="bi bi-arrow-right"></i></a>
                    </div>
                    @foreach($new_customers->take(5) as $c)
                    <div class="d-flex align-items-center gap-3 {{ $loop->last ? '' : 'mb-3' }}">
                        <span class="avatar">{{ strtoupper(substr(data_get($c, 'first_name', 'C'), 0, 1) . substr(data_get($c, 'last_name', ''), 0, 1)) }}</span>
                        <div class="min-w-0 flex-grow-1">
                            <div class="fw-semibold text-truncate">{{ data_get($c, 'first_name') }} {{ data_get($c, 'last_name') }}</div>
                            <small class="text-secondary d-block text-truncate">{{ data_get($c, 'email') }}</small>
                        </div>
                        <small class="text-secondary text-nowrap">{{ \Carbon\Carbon::parse(data_get($c, 'created_at'))->diffForHumans(null, true, true) }}</small>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
    @endsection

    @section('script')
    <script>
    </script>
    @endsection