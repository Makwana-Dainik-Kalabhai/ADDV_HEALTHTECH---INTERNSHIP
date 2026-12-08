@extends('admin.layout')

@section('title', 'Order Details')

@section('styles')
@vite(['resources/css/admin/order-details.css'])
@endsection

@section('main-content')
@php
$id = data_get($order, 'id');
$number = data_get($order, 'order_number');
$status = strtolower(data_get($order, 'order_status', 'pending'));
$payStatus = strtolower(data_get($order, 'payment_status', 'pending'));
$payment = data_get($order, 'payment');
$user = data_get($order, 'user');
$address = data_get($order, 'address');
$items = collect(data_get($order, 'orderItems', []));

$statusMeta = [
'pending' => ['bg-warning-subtle text-warning-emphasis', 'bi-clock', 'Pending', 0],
'processing' => ['bg-primary-subtle text-primary-emphasis', 'bi-gear', 'Processing', 1],
'shipped' => ['bg-info-subtle text-info-emphasis', 'bi-truck', 'Shipped', 2],
'delivered' => ['bg-success-subtle text-success-emphasis', 'bi-check-circle', 'Delivered', 3],
'cancelled' => ['bg-danger-subtle text-danger-emphasis', 'bi-x-circle', 'Cancelled', null],
];
[$badgeClass, $badgeIcon, $badgeLabel, $step] = $statusMeta[$status] ?? $statusMeta['pending'];

$steps = ['Placed' => 'bi-receipt', 'Processing' => 'bi-gear', 'Shipped' => 'bi-truck', 'Delivered' => 'bi-house-door'];


$itemsTotal = $items->sum('subtotal');
$extra = data_get($order, 'total_amount', 0) - $itemsTotal;
$customer = trim(data_get($user, 'first_name', '') . ' ' . data_get($user, 'last_name', ''));
$created = data_get($order, 'created_at') ? \Carbon\Carbon::parse(data_get($order, 'created_at')) : null;
$updated = data_get($order, 'updated_at') ? \Carbon\Carbon::parse(data_get($order, 'updated_at')) : null;
$paidOn = data_get($payment, 'payment_date') ? \Carbon\Carbon::parse(data_get($payment, 'payment_date')) : null;
$closed = in_array($status, ['delivered', 'cancelled']);
@endphp

<!-- Heading -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="/admin" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/orders" class="text-decoration-none">Orders</a></li>
                <li class="breadcrumb-item active" aria-current="page">#{{ $number }}</li>
            </ol>
        </nav>
        <h1 class="h3 mb-0 d-flex flex-wrap align-items-center gap-2">
            Order #{{ $number }}
            <span class="badge rounded-pill {{ $badgeClass }} fs-6 px-3 py-2"><i class="bi {{ $badgeIcon }}"></i> {{ $badgeLabel }}</span>
        </h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="/admin/orders" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-arrow-left"></i> All orders</a>
        <a href="/admin/orders/{{ $id }}/invoice" target="_blank" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-printer"></i> Print invoice</a>
        @if(data_get($user, 'email'))
        <a href="mailto:{{ data_get($user, 'email') }}?subject=Your order #{{ $number }}" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-envelope"></i> Email customer</a>
        @endif
    </div>
</div>

<!-- Summary strip -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-md-4">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <small class="summary-label">Placed on</small>
                <div class="summary-value">{{ $created ? $created->format('d M Y') : '—' }}</div>
                @if($created)<small class="text-secondary">{{ $created->format('h:i A') }} · {{ $created->diffForHumans() }}</small>@endif
            </div>
            <div class="col-6 col-md-3">
                <small class="summary-label">Order total</small>
                <div class="summary-value text-primary">₹{{ number_format(data_get($order, 'total_amount', 0), 2) }}</div>
                <small class="text-secondary">{{ $items->sum('quantity') }} unit(s) · {{ $items->count() }} product(s)</small>
            </div>
            <div class="col-6 col-md-3">
                <small class="summary-label">Payment</small>
                <div class="summary-value">Razorpay</div>
                <span class="badge rounded-pill bg-success-subtle text-success-emphasis">Paid</span>
            </div>
            <div class="col-6 col-md-3">
                <small class="summary-label">Customer</small>
                <div class="summary-value">{{ $customer ?: 'Customer #' . data_get($order, 'user_id') }}</div>
                <small class="text-secondary">{{ data_get($user, 'email') }}</small>
            </div>
        </div>

        <hr class="my-4">

        <!-- Progress -->
        @if($status === 'cancelled')
        <div class="alert alert-danger d-flex align-items-center gap-2 mb-0">
            <i class="bi bi-x-octagon fs-5"></i> This order was cancelled{{ $updated ? ' on ' . $updated->format('d M Y') : '' }}.
        </div>
        @else
        <ol class="order-steps list-unstyled d-flex mb-0">
            @foreach($steps as $label => $icon)
            <li class="{{ $loop->index <= $step ? 'done' : '' }} {{ $loop->index === $step && $step < 3 ? 'current' : '' }}">
                <span><i class="bi {{ $loop->index <= $step ? 'bi-check-lg' : $icon }}"></i></span>
                <small>{{ $label }}</small>
            </li>
            @endforeach
        </ol>
        @endif
    </div>
</div>

<div class="row g-4">

    <!-- ================= Left column ================= -->
    <div class="col-xl-8">

        <!-- Items -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 detail-title"><i class="bi bi-box-seam"></i> Items ({{ $items->count() }})</h2>

                <div class="table-responsive">
                    <table class="table align-middle admin-table mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if(data_get($item, 'product.image'))
                                        <img src="{{ data_get($item, 'product.image') }}" alt="" class="item-img" loading="lazy">
                                        @else
                                        <span class="item-img item-img-ph"><i class="bi bi-image"></i></span>
                                        @endif
                                        <div>
                                            <a href="/admin/products/{{ data_get($item, 'product_id') }}" class="fw-semibold text-reset text-decoration-none item-name">{{ data_get($item, 'product.name', 'Product unavailable') }}</a>
                                            <div class="small text-secondary">{{ data_get($item, 'product.category.name') }}@if(data_get($item, 'product.brand')) · {{ data_get($item, 'product.brand') }}@endif</div>
                                            <div class="small text-secondary">Product ID #{{ data_get($item, 'product_id') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap">₹{{ number_format(data_get($item, 'price'), 2) }}</td>
                                <td class="text-center"><span class="badge rounded-pill bg-light text-dark border">× {{ data_get($item, 'quantity') }}</span></td>
                                <td class="text-end fw-bold text-nowrap">₹{{ number_format(data_get($item, 'subtotal'), 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Price summary -->
                <div class="row justify-content-end mt-3">
                    <div class="col-md-6 col-xl-5 text-end">
                        <dl class="info-list mb-0">
                            <div>
                                <dt>Items subtotal</dt>
                                <dd>₹{{ number_format($itemsTotal, 2) }}</dd>
                            </div>
                            <div class="grand">
                                <dt>Order total</dt>
                                <dd>₹{{ number_format(data_get($order, 'total_amount', 0), 2) }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 detail-title"><i class="bi bi-credit-card-2-front"></i> Payment Details</h2>

                <div class="row g-4">
                    <div class="col-md-6">
                        <dl class="info-list mb-0">
                            <div>
                                <dt>Payment ID</dt>
                                <dd>#{{ data_get($payment, 'id') }}</dd>
                            </div>
                            <div>
                                <dt>Method</dt>
                                <dd>Razorpay</dd>
                            </div>
                            <div>
                                <dt>Status</dt>
                                <dd>Paid</dd>
                            </div>
                            <div>
                                <dt>Amount</dt>
                                <dd>₹{{ number_format(data_get($payment, 'amount'), 2) }}</dd>
                            </div>
                            <div>
                                <dt>Paid on</dt>
                                <dd>{{ $paidOn ? $paidOn->format('d M Y, h:i A') : '—' }}</dd>
                            </div>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="info-list mb-0">
                            <div>
                                <dt>Transaction ID</dt>
                                <dd class="text-break">{{ data_get($payment, 'transaction_id') ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt>Razorpay order</dt>
                                <dd class="text-break">{{ data_get($payment, 'razorpay_order_id') ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt>Razorpay payment</dt>
                                <dd class="text-break">{{ data_get($payment, 'razorpay_payment_id') ?: '—' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= Right column ================= -->
    <div class="col-xl-4">

        <!-- Manage order -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 manage-card">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 detail-title"><i class="bi bi-sliders"></i> Manage Order</h2>

                <form class="payment-status-form" method="post">
                    <input type="hidden" name="order_id" value="{{ $order->id }}" />
                    <div class="mb-3">
                        <label for="order_status" class="form-label fw-semibold small">Order status</label>
                        <select id="order_status" name="order_status" class="form-select">
                            @foreach(['placed' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $value => $label)
                            <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn-vk btn-light-vk w-100"><i class="bi bi-check2-circle"></i> Save changes</button>
                </form>

                <hr class="my-3">

                <button type="button" class="btn btn-outline-danger w-100 rounded-pill cancel-order" data-bs-toggle="modal" data-bs-target="#cancelModal" {{ $closed ? 'disabled' : '' }}>
                    <i class="bi bi-x-octagon"></i> Cancel this order
                </button>
                @if($closed)<div class="form-text text-center">{{ ucfirst($status) }} orders can't be cancelled.</div>@endif
            </div>
        </div>

        <!-- Customer -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 detail-title"><i class="bi bi-person"></i> Customer</h2>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="avatar">{{ strtoupper(substr($customer ?: 'C', 0, 1)) }}</span>
                    <div class="min-w-0">
                        <div class="fw-semibold">{{ $customer ?: 'Customer #' . data_get($order, 'user_id') }}</div>
                        <small class="text-secondary">Customer ID #{{ data_get($order, 'user_id') }}</small>
                    </div>
                </div>
                <ul class="list-unstyled contact-list mb-3">
                    @if(data_get($user, 'email'))<li><i class="bi bi-envelope"></i> <a href="mailto:{{ data_get($user, 'email') }}" class="text-reset text-break">{{ data_get($user, 'email') }}</a></li>@endif
                    @if(data_get($user, 'phone'))<li><i class="bi bi-telephone"></i> <a href="tel:{{ data_get($user, 'phone') }}" class="text-reset">{{ data_get($user, 'phone') }}</a></li>@endif
                </ul>
                <a href="/admin/customers/{{ data_get($order, 'user_id') }}" class="btn btn-sm btn-light border rounded-pill w-100">View customer profile</a>
            </div>
        </div>

        <!-- Delivery address -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 detail-title"><i class="bi bi-geo-alt"></i> Delivery Address</h2>
                @if($address)
                <div class="d-flex align-items-center gap-2 mb-1">
                    <strong>{{ data_get($address, 'full_name') }}</strong>
                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">{{ ucfirst(data_get($address, 'address_type')) }}</span>
                </div>
                <p class="text-secondary small my-2">
                    {{ data_get($address, 'address') }}<br>
                    {{ data_get($address, 'city') }}, {{ data_get($address, 'state') }} – {{ data_get($address, 'pincode') }}
                </p>
                <div class="small fw-semibold"><i class="bi bi-telephone text-primary"></i> {{ data_get($address, 'phone') }}</div>
                @else
                <p class="text-secondary small mb-0">The address for this order is no longer available.</p>
                @endif
            </div>
        </div>

        <!-- Record -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3 p-md-4">
                <h2 class="h5 detail-title"><i class="bi bi-clock-history"></i> Record</h2>
                <dl class="info-list mb-0">
                    <div>
                        <dt>Order ID</dt>
                        <dd>#{{ $id }}</dd>
                    </div>
                    <div>
                        <dt>Order number</dt>
                        <dd>{{ $number }}</dd>
                    </div>
                    <div>
                        <dt>Address ID</dt>
                        <dd>{{ data_get($order, 'address_id') ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt>Created</dt>
                        <dd>{{ $created ? $created->format('d M Y, h:i A') : '—' }}</dd>
                    </div>
                    <div>
                        <dt>Last updated</dt>
                        <dd>{{ $updated ? $updated->format('d M Y, h:i A') : '—' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection


@section("script")
<script>
    $(document).ready(function() {
        $(".payment-status-form").submit(async function(e) {
            e.preventDefault();

            let form = $(this).serializeArray();

            await $.ajax({
                url: "{{ route('admin.orders.updatestatus') }}",
                method: "POST",
                data: form,
                success: function(res) {
                    if (res.status) showToast(res.message, "success");
                    else showToast("Something went wrong", "danger");
                },
                error: function(xhr, status, error) {
                    showToast(error, "danger");
                }
            });
        });


        $(".cancel-order").click(async function() {
            await $.ajax({
                url: "{{ route('admin.orders.cancel', request('id')) }}",
                method: "POST",
                success: function(res) {
                    if (res.status) showToast(res.message, "success");
                    else showToast("Something went wrong", "danger");
                },
                error: function(xhr, status, error) {
                    showToast(error, "danger");
                }
            });
        });
    });
</script>
@endsection