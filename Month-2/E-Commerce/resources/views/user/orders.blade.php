@extends("user.layout")

@section("title")
<title>My Orders | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/empty-state.css", "resources/css/orders.css"])
@endsection

@section("main-content")
@php
/* order_status enum: [badge classes, icon, label, progress step (null = no tracker)] */
$statusMeta = [
'pending' => ['bg-warning-subtle text-warning-emphasis', 'bi-clock', 'Pending', 0],
'processing' => ['bg-primary-subtle text-primary-emphasis', 'bi-gear', 'Processing', 1],
'shipped' => ['bg-info-subtle text-info-emphasis', 'bi-truck', 'Shipped', 2],
'delivered' => ['bg-success-subtle text-success-emphasis', 'bi-check-circle', 'Delivered', 3],
'cancelled' => ['bg-danger-subtle text-danger-emphasis', 'bi-x-circle', 'Cancelled', null],
];

/* orders.payment_status enum: pending, paid, failed, refunded */
$payBadge = [
'pending' => 'bg-warning-subtle text-warning-emphasis',
'paid' => 'bg-success-subtle text-success-emphasis',
'failed' => 'bg-danger-subtle text-danger-emphasis',
'refunded' => 'bg-secondary-subtle text-secondary-emphasis',
];

/* payments.payment_method enum */
$methodLabel = [
'cod' => 'Cash on Delivery', 'upi' => 'UPI', 'card' => 'Card',
'net_banking' => 'Net Banking', 'razorpay' => 'Razorpay (Online)',
];

$steps = ['Placed' => 'bi-receipt', 'Processing' => 'bi-gear', 'Shipped' => 'bi-truck', 'Delivered' => 'bi-house-door'];
@endphp

<main>
    <section class="orders-section">
        <div class="container">

            <!-- Heading -->
            <div class="mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-2">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="/profile">My Account</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Orders</li>
                    </ol>
                </nav>
                <h1 class="h2 mb-1">My Orders
                    <small class="fs-6 fw-normal text-secondary">({{ method_exists($orders, 'total') ? $orders->total() : $orders->count() }})</small>
                </h1>
                <p class="text-secondary mb-0">Track, review and manage everything you've ordered.</p>
            </div>

            @if($orders->count() > 0)

            <!-- Filters -->
            <div class="bg-white border rounded-4 shadow-sm p-3 mb-4 d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center">
                <div class="nav nav-pills order-filters gap-2 flex-nowrap overflow-auto pb-1 pb-lg-0">
                    <button type="button" class="nav-link order-filter active text-nowrap" data-status="all">All Orders</button>
                    <button type="button" class="nav-link order-filter text-nowrap" data-status="pending">Pending</button>
                    <button type="button" class="nav-link order-filter text-nowrap" data-status="processing">Processing</button>
                    <button type="button" class="nav-link order-filter text-nowrap" data-status="shipped">Shipped</button>
                    <button type="button" class="nav-link order-filter text-nowrap" data-status="delivered">Delivered</button>
                    <button type="button" class="nav-link order-filter text-nowrap" data-status="cancelled">Cancelled</button>
                </div>
                <div class="order-search input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="search" id="orderSearch" class="form-control border-start-0" placeholder="Search by order number" aria-label="Search by order number">
                </div>
            </div>

            <!-- Orders -->
            <div id="orderList">
                @foreach($orders as $order)
                @php
                $status = strtolower($order->order_status ?? 'pending');
                [$badgeClass, $badgeIcon, $badgeLabel, $step] = $statusMeta[$status] ?? $statusMeta['pending'];

                $payment = $order->payment;
                $payStatus = strtolower($order->payment_status ?? 'pending');
                $method = strtolower($payment->payment_method ?? '');

                $itemsTotal = $order->orderItems->sum('subtotal');
                $extra = $order->total_amount - $itemsTotal;
                @endphp

                <article class="order-card bg-white border rounded-4 shadow-sm mb-3" data-status="{{ $status }}" data-number="{{ $order->order_number }}">

                    <!-- Header -->
                    <header class="order-head d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 p-md-4">
                        <div class="d-flex flex-wrap gap-3 gap-md-5">
                            <div><small>Order number</small><strong>#{{ $order->order_number }}</strong></div>
                            <div><small>Placed on</small><strong>{{ optional($order->created_at)->format('d M Y') ?? '—' }}</strong></div>
                            <div><small>Total</small><strong>₹{{ number_format($order->total_amount, 2) }}</strong></div>
                            <div class="d-none d-md-block"><small>Ship to</small><strong>{{ $order->address->full_name ?? '—' }}</strong></div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge rounded-pill {{ $badgeClass }} px-3 py-2"><i class="bi {{ $badgeIcon }}"></i> {{ $badgeLabel }}</span>
                            <span class="badge rounded-pill {{ $payBadge[$payStatus] ?? 'bg-secondary-subtle text-secondary-emphasis' }} px-3 py-2">
                                <i class="bi bi-credit-card"></i> Payment {{ ucfirst($payStatus) }}
                            </span>
                        </div>
                    </header>

                    <div class="p-3 p-md-4">

                        <!-- Progress -->
                        @if($status === 'cancelled')
                        <div class="alert alert-danger small d-flex align-items-center gap-2 py-2">
                            <i class="bi bi-x-octagon"></i> This order was cancelled.
                        </div>
                        @else
                        <ol class="order-steps list-unstyled d-flex mb-4">
                            @foreach($steps as $label => $icon)
                            <li class="{{ $loop->index <= $step ? 'done' : '' }} {{ $loop->index === $step && $step < 3 ? 'current' : '' }}">
                                <span><i class="bi {{ $loop->index <= $step ? 'bi-check-lg' : $icon }}"></i></span>
                                <small>{{ $label }}</small>
                            </li>
                            @endforeach
                        </ol>
                        @endif

                        <!-- Items -->
                        @foreach($order->orderItems as $item)
                        <div class="order-item d-flex align-items-center gap-3 {{ $loop->last ? '' : 'pb-3 mb-3 border-bottom' }}">
                            <a href="/product-details/{{ $item->product_id }}" class="flex-shrink-0">
                                <img class="order-thumb" src="{{ $item->product->image ?? '' }}" alt="{{ $item->product->name ?? 'Product' }}" loading="lazy">
                            </a>
                            <div class="flex-grow-1 min-w-0">
                                <small class="text-uppercase fw-semibold text-secondary">{{ $item->product->category->name ?? '' }}</small>
                                <h3 class="h6 mb-1">
                                    <a href="/product-details/{{ $item->product_id }}" class="text-reset text-decoration-none item-link">{{ $item->product->name ?? 'Product unavailable' }}</a>
                                </h3>
                                <span class="small text-secondary">Qty {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</span>
                            </div>
                            <strong class="text-end">₹{{ number_format($item->subtotal, 2) }}</strong>
                        </div>
                        @endforeach
                    </div>

                    <!-- Footer actions -->
                    <footer class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 px-md-4 py-3 border-top">
                        <a href="/contact" class="small fw-semibold text-decoration-none"><i class="bi bi-headset"></i> Need help?</a>

                        <button type="button" class="btn-vk btn-light-vk btn-sm-vk view-details"
                            data-target="#details-{{ $order->id }}" aria-expanded="false" aria-controls="details-{{ $order->id }}">
                            <span class="label">View details</span> <i class="bi bi-chevron-down chev"></i>
                        </button>
                    </footer>

                    <!-- Details (toggled by jQuery below) -->
                    <div class="details-panel" id="details-{{ $order->id }}" style="display: none;">
                        <div class="order-details p-3 p-md-4 border-top">
                            <div class="row g-3">

                                <!-- Delivery address -->
                                <div class="col-md-4">
                                    <div class="detail-box h-100">
                                        <h4><i class="bi bi-geo-alt"></i> Delivery address</h4>
                                        @if($order->address)
                                        <strong>{{ $order->address->full_name }}</strong>
                                        <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis ms-1">{{ ucfirst($order->address->address_type) }}</span>
                                        <p class="small text-secondary my-2">{{ $order->address->address }}<br>{{ $order->address->city }}, {{ $order->address->state }} – {{ $order->address->pincode }}</p>
                                        <span class="small fw-semibold"><i class="bi bi-telephone text-primary"></i> {{ $order->address->phone }}</span>
                                        @else
                                        <p class="small text-secondary mb-0">Address no longer available.</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Payment -->
                                <div class="col-md-4">
                                    <div class="detail-box h-100">
                                        <h4><i class="bi bi-credit-card-2-front"></i> Payment details</h4>
                                        @if($payment)
                                        <dl class="detail-list mb-0">
                                            <div>
                                                <dt>Method</dt>
                                                <dd>{{ $methodLabel[$method] ?? ucfirst(str_replace('_', ' ', $method)) }}</dd>
                                            </div>
                                            <div>
                                                <dt>Status</dt>
                                                <dd>{{ ucfirst($payment->payment_status) }}</dd>
                                            </div>
                                            <div>
                                                <dt>Amount</dt>
                                                <dd>₹{{ number_format($payment->amount, 2) }}</dd>
                                            </div>
                                            <div>
                                                <dt>Paid on</dt>
                                                <dd>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y, h:i A') : '—' }}</dd>
                                            </div>
                                            @if($payment->transaction_id)
                                            <div>
                                                <dt>Transaction ID</dt>
                                                <dd class="text-break">{{ $payment->transaction_id }}</dd>
                                            </div>
                                            @endif
                                            @if($payment->razorpay_order_id)
                                            <div>
                                                <dt>Razorpay order</dt>
                                                <dd class="text-break">{{ $payment->razorpay_order_id }}</dd>
                                            </div>
                                            @endif
                                            @if($payment->razorpay_payment_id)
                                            <div>
                                                <dt>Razorpay payment</dt>
                                                <dd class="text-break">{{ $payment->razorpay_payment_id }}</dd>
                                            </div>
                                            @endif
                                        </dl>
                                        @if($method === 'cod' && $payStatus !== 'paid')
                                        <div class="alert alert-warning small py-2 mt-3 mb-0">
                                            <i class="bi bi-cash-coin"></i> Pay ₹{{ number_format($payment->amount, 2) }} in cash on delivery.
                                        </div>
                                        @endif
                                        @else
                                        <p class="small text-secondary mb-0">No payment record found for this order.</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Price summary -->
                                <div class="col-md-4">
                                    <div class="detail-box h-100">
                                        <h4><i class="bi bi-receipt"></i> Price summary</h4>
                                        <dl class="detail-list mb-0">
                                            <div>
                                                <dt>Items ({{ $order->orderItems->sum('quantity') }})</dt>
                                                <dd>₹{{ number_format($itemsTotal, 2) }}</dd>
                                            </div>
                                            @if($extra > 0)
                                            <div>
                                                <dt>Delivery &amp; other</dt>
                                                <dd>₹{{ number_format($extra, 2) }}</dd>
                                            </div>
                                            @endif
                                            <div class="total">
                                                <dt>Order total</dt>
                                                <dd>₹{{ number_format($order->total_amount, 2) }}</dd>
                                            </div>
                                        </dl>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- No match for the current filter -->
            <div id="noMatch" class="empty-state card-vk d-none">
                <div class="empty-icon"><i class="bi bi-search"></i></div>
                <h2>No orders found</h2>
                <p>Try a different filter or order number.</p>
            </div>

            @if(method_exists($orders, 'hasPages') && $orders->hasPages())
            <div class="d-flex justify-content-center mt-4">{{ $orders->links() }}</div>
            @endif

            @else

            <!-- No orders at all -->
            <div class="empty-state card-vk">
                <div class="empty-icon"><i class="bi bi-box-seam"></i></div>
                <h2>No orders yet</h2>
                <p>When you place an order, it will show up here so you can track it.</p>
                <a href="/shop" class="btn-vk btn-primary-vk"><i class="bi bi-shop"></i> Start Shopping</a>
            </div>

            @endif

        </div>
    </section>
</main>
@endsection

@section("script")
<script>
    $(function() {
        let status = "all";

        /* ---- Show / hide order details (plain jQuery, no Bootstrap collapse) ---- */
        $(".view-details").on("click", function() {
            const $btn = $(this);
            const $panel = $($btn.data("target"));
            const opening = !$panel.is(":visible");

            $panel.stop(true, true).slideToggle(250);
            $btn.attr("aria-expanded", opening);
            $btn.find(".label").text(opening ? "Hide details" : "View details");
        });

        /* ---- Filter by status + search by order number ---- */
        const filterOrders = () => {
            const query = $("#orderSearch").val().trim().toLowerCase();
            let shown = 0;

            $(".order-card").each(function() {
                const matchStatus = status === "all" || $(this).data("status") === status;
                const matchNumber = String($(this).data("number")).toLowerCase().includes(query);
                $(this).toggle(matchStatus && matchNumber);
                if (matchStatus && matchNumber) shown++;
            });

            $("#noMatch").toggleClass("d-none", shown > 0);
        };

        $(".order-filter").on("click", function() {
            $(".order-filter").removeClass("active");
            $(this).addClass("active");
            status = $(this).data("status");
            filterOrders();
        });

        $("#orderSearch").on("input", filterOrders);
    });
</script>
@endsection