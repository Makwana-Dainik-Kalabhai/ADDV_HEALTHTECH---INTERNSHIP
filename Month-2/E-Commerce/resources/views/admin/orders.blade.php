@extends('admin.layout')

@section('title', 'Orders')

@section('styles')
@vite(['resources/css/admin/products.css', 'resources/css/admin/orders.css'])
@endsection

@section('main-content')
@php
$statusCounts = [""=>$total_orders, "placed"=>$placed, "processing"=>$processing, "shipped"=>$shipped, "delivered"=>$delivered, "cancelled"=>$cancelled];


$statCards = [
['Total orders', number_format($total_orders), 'bi-bag-check', 'primary'],
['Revenue (paid)', '₹' . number_format($revenue), 'bi-currency-rupee', 'success'],
['Pending orders', number_format($placed), 'bi-hourglass-split', 'warning'],
['Delivered', number_format($delivered), 'bi-patch-check', 'primary'],
];

$tabs = ['' => 'All', 'placed' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
@endphp

<!-- Heading -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="/admin" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Orders</li>
            </ol>
        </nav>
        <h1 class="h3 mb-0">Orders <small class="fs-6 fw-normal text-secondary" id="totalCount">({{ $total_orders }})</small></h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="/admin/orders/export" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-download"></i> Export CSV</a>
        <a href="/admin/payments" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-credit-card-2-front"></i> Payments</a>
    </div>
</div>


<!-- Summary cards -->
<div class="row g-3 mb-4">
    @foreach($statCards as [$label, $value, $icon, $tone])
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <span class="mini-icon tone-{{ $tone }}"><i class="bi {{ $icon }}"></i></span>
                <div>
                    <div class="fs-5 fw-bold text-dark lh-1">{{ $value }}</div>
                    <small class="text-secondary">{{ $label }}</small>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <!-- Status tabs -->
        <div class="status-tabs mb-3" role="tablist" aria-label="Order status">
            @foreach($tabs as $key => $label)
            <button type="button" class="status-tab {{ ($key==""?"active":"") }}" {{ $statusCounts[$key]==0?"disabled":"" }} data-status="{{ $key }}">
                {{ $label }} <span class="count">{{ $statusCounts[$key] ?? 0 }}</span>
            </button>
            @endforeach
        </div>

        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="search" name="search" class="form-control bg-light border-0" placeholder="Order no., customer name, email or phone" aria-label="Search orders">
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <input type="date" name="from_date" class="form-control bg-light border-0" aria-label="From date" title="From date">
            </div>
            <div class="col-6 col-lg-2">
                <input type="date" name="to_date" class="form-control bg-light border-0" aria-label="To date" title="To date">
            </div>
            <div class="col-12 col-lg-2 offset-lg-0">
                <select name="sort" class="form-select bg-light border-0" aria-label="Sort by">
                    @foreach(['created_at,desc' => 'Newest first', 'created_at,asc' => 'Oldest first', 'total_amount,desc' => 'Amount: High to Low', 'total_amount,asc' => 'Amount: Low to High'] as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-2">
                <button type="button" class="btn-vk btn-light-vk btn-sm-vk apply-filter">Apply filters</button>
                <button type="button" id="resetFilters" class="btn-vk btn-light-vk btn-sm-vk d-none"><i class="bi bi-x-lg"></i> Reset filters</button>
            </div>
        </div>
    </div>
</div>

<div id="ordersContainer" class="list-wrap">
    <div class="list-body">
        @include('admin.orders.orders-list')
    </div>
</div>
@endsection

@section('script')
<script>
    $(function() {
        /* ---- Status tabs ---- */
        $('.status-tab').on('click', function() {
            $('.status-tab').removeClass('active');
            $(this).addClass('active');
            $('#orderStatus').val($(this).data('status'));

            let status = $(this).attr("data-status");
            sendAjaxRequest("{{ route('admin.orders.statusfilter') }}", {
                status
            });
        });
    });

    const applyFilter = () => {
        let search = $("input[name='search']").val();
        let from_date = $("input[name='from_date']").val();
        let to_date = $("input[name='to_date']").val();
        let sort = $("select[name='sort']").val();

        sendAjaxRequest("{{ route('admin.orders.filter') }}", {
            search,
            from_date,
            to_date,
            sort
        });
    }

    $(document).ready(function() {
        $(".apply-filter").click(function() {
            applyFilter();
        });
    });
</script>
@endsection