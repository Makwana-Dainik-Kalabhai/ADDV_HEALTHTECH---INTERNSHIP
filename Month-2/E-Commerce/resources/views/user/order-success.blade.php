@extends("user.layout")

@section("title")
<title>Order Placed | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css"])
@endsection

@section("main-content")
<style>
    .success-section {
        padding: 3rem 0 4rem;
        min-height: 65vh;
        display: flex;
        align-items: center;
    }

    /* Top accent strip */
    .success-card {
        position: relative;
        overflow: hidden;
        animation: fadeUp 0.6s ease both;
    }

    .success-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 6px;
        background: linear-gradient(90deg, var(--success), var(--primary), #7c3aed);
    }

    /* Animated tick with a ripple ring */
    .success-icon {
        position: relative;
        width: 96px;
        height: 96px;
        display: grid;
        place-items: center;
        font-size: 3rem;
        color: #fff;
        background: linear-gradient(135deg, var(--success), #059669);
        border-radius: 50%;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.35);
        animation: pop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }

    .success-icon::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 3px solid var(--success);
        animation: ripple 1.8s ease-out 0.4s infinite;
    }

    @keyframes pop {
        from {
            transform: scale(0);
        }

        to {
            transform: scale(1);
        }
    }

    @keyframes ripple {
        from {
            transform: scale(1);
            opacity: 0.6;
        }

        to {
            transform: scale(1.7);
            opacity: 0;
        }
    }

    /* Order summary box */
    .order-summary {
        background: var(--bg);
        border: 1px dashed #c7d2fe;
    }

    /* Status steps */
    .next-steps {
        position: relative;
    }

    .next-steps::before {
        content: "";
        position: absolute;
        top: 19px;
        left: 12%;
        right: 12%;
        height: 2px;
        background: var(--border);
    }

    .next-steps li {
        position: relative;
        z-index: 1;
        flex: 1;
    }

    .next-steps li span {
        width: 40px;
        height: 40px;
        margin: 0 auto 0.4rem;
        display: grid;
        place-items: center;
        color: var(--text-muted);
        background: var(--surface);
        border: 2px solid var(--border);
        border-radius: 50%;
    }

    .next-steps li small {
        color: var(--text-muted);
        font-weight: 500;
    }

    .next-steps li.done span {
        color: #fff;
        background: var(--success);
        border-color: var(--success);
    }

    .next-steps li.done small {
        color: var(--success);
        font-weight: 700;
    }
</style>



<main>
    <section class="success-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 col-xl-6">

                    <div class="success-card bg-white border rounded-4 shadow-lg text-center p-4 p-md-5">

                        <!-- Animated tick -->
                        <div class="success-icon mx-auto mb-4"><i class="bi bi-check-lg"></i></div>

                        <h1 class="h2 mb-2">Order Placed Successfully!</h1>
                        <p class="text-secondary mb-4">
                            Thank you for shopping with VoltKart. We've received your order and a confirmation will be sent to your email shortly.
                        </p>

                        <!-- Order summary -->
                        <div class="order-summary text-start rounded-4 p-3 p-md-4 mb-4">
                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-secondary d-block">Order ID</small>
                                    <strong>#{{ $order->order_number ?? $order->id ?? '—' }}</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-secondary d-block">Order date</small>
                                    <strong>{{ now()->format('d M Y') }}</strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-secondary d-block">Payment</small>
                                    <strong>
                                        @if(($order->payment_method ?? 'online') === 'cod')
                                        <i class="bi bi-cash-coin text-success"></i> Cash on Delivery
                                        @else
                                        <i class="bi bi-credit-card-2-front text-success"></i> Paid Online
                                        @endif
                                    </strong>
                                </div>
                                <div class="col-6">
                                    <small class="text-secondary d-block">Total amount</small>
                                    <strong>₹{{ number_format($order->total_amount ?? 0) }}</strong>
                                </div>
                                <div class="col-12">
                                    <hr class="my-1">
                                    <small class="text-secondary d-block mt-2">Estimated delivery</small>
                                    <strong><i class="bi bi-truck text-primary"></i> {{ now()->addDays(4)->format('D, d M Y') }}</strong>
                                </div>
                            </div>
                        </div>

                        <!-- What's next -->
                        <ol class="next-steps list-unstyled d-flex justify-content-between text-center mb-4">
                            <li class="done"><span><i class="bi bi-check-lg"></i></span><small>Confirmed</small></li>
                            <li><span><i class="bi bi-box-seam"></i></span><small>Packed</small></li>
                            <li><span><i class="bi bi-truck"></i></span><small>Shipped</small></li>
                            <li><span><i class="bi bi-house-door"></i></span><small>Delivered</small></li>
                        </ol>

                        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                            <a href="/orders" class="btn-vk btn-primary-vk"><i class="bi bi-box-seam"></i> View My Orders</a>
                            <a href="/shop" class="btn-vk btn-light-vk"><i class="bi bi-bag"></i> Continue Shopping</a>
                        </div>
                    </div>

                    <p class="text-center small text-secondary mt-3 mb-0">
                        Need help with your order? <a href="/contact" class="fw-semibold text-decoration-none">Contact support</a>
                    </p>

                </div>
            </div>
        </div>
    </section>
</main>
@endsection