{{-- resources/views/admin/products/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Products')

@section('styles')
@vite(['resources/css/admin/products.css'])
@endsection

@section('main-content')
@php

$counts ??= ['total' => sizeof($products), 'in_stock' => sizeof($products->where("stock", ">", 0)), 'low' => sizeof($products->whereBetween("stock", [1, 5])), 'out'=> sizeof($products->where("stock", "=", 0))];

/* stock level => [label, badge classes, bar colour] */
$stockMeta = function ($stock) {
if ($stock <= 0) return ['Out of stock', 'bg-danger-subtle text-danger-emphasis' , 'bg-danger' ];
    if ($stock <=5) return ['Low stock', 'bg-warning-subtle text-warning-emphasis' , 'bg-warning' ];
    return ['In stock', 'bg-success-subtle text-success-emphasis' , 'bg-success' ];
    };
    @endphp

    <!-- Heading -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="/admin" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0">Products <small class="fs-6 fw-normal text-secondary">({{ session("all_products") }})</small></h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="/admin/products/export" class="btn-vk btn-light-vk btn-sm-vk"><i class="bi bi-download"></i> Export CSV</a>
            <a href="/admin/products/add" class="btn-vk btn-primary-vk btn-sm-vk"><i class="bi bi-plus-lg"></i> Add Product</a>
        </div>
    </div>


    <!-- Quick stock filters -->
    <div class="row g-3 mb-4">
        @foreach([
        ['All products', $counts['total'], 'bi-box-seam', 'primary', "allproducts"],
        ['In stock', $counts['in_stock'], 'bi-check-circle', 'success', "instockproducts"],
        ['Low stock', $counts['low'], 'bi-exclamation-triangle', 'warning', "lowstockproducts"],
        ['Out of stock', $counts['out'], 'bi-x-circle', 'danger', "outstockproducts"],
        ] as $ind=>[$label, $count, $icon, $tone, $route])

        <div class="col-6 col-lg-3 stock-filter" data-route="{{ $route }}">
            <button class="w-100 mini-stat card border-0 shadow-sm rounded-4 text-decoration-none {{ $ind==0?"active":"" }}">
                <div class="card-body d-flex align-items-center text-start gap-3 p-3">
                    <span class="mini-icon tone-{{ $tone }}"><i class="bi {{ $icon }}"></i></span>
                    <div>
                        <div class="fs-5 fw-bold text-dark lh-1">{{ $count }}</div>
                        <small class="text-secondary">{{ $label }}</small>
                    </div>
                </div>
            </button>
        </div>
        @endforeach
    </div>

    <!-- Filters + view toggle -->
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body p-3">
            <div class="row align-items-center">
                <div class="col-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="Search by product name or ID" aria-label="Search products">
                    </div>
                </div>
                <div class="col-3"></div>
                <div class="col-4 d-flex gap-2 justify-content-end">
                    <button class="btn-vk btn-light-vk btn-sm-vk apply-filter">Apply Filter</button>
                    <button class="btn-vk btn-light-vk btn-sm-vk reset-filter"><i class="bi bi-x-lg"></i></button>
                    <div class="btn-group ms-lg-1" role="group" aria-label="Switch view">
                        <button type="button" class="btn btn-light border view-btn active" data-view=".products-table" title="Table view"><i class="bi bi-list-ul"></i></button>
                        <button type="button" class="btn btn-light border view-btn" data-view=".products-grid" title="Grid view"><i class="bi bi-grid-3x3-gap"></i></button>
                    </div>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-3 col-lg-4">
                    <select name="category" class="form-select bg-light border-0" aria-label="Category">
                        <option value="">All categories</option>
                        @foreach($categories as $c)
                        <option value="{{ data_get($c, 'id') }}">{{ data_get($c, 'name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-3 col-lg-4">
                    <select name="stock" class="form-select bg-light border-0" aria-label="Stock status">
                        <option value="">Any stock</option>
                        <option value=">,0">In stock</option>
                        <option value="1,6">Low stock</option>
                        <option value="=,0">Out of stock</option>
                    </select>
                </div>
                <div class="col-3 col-lg-4">
                    <select name="sort" class="form-select bg-light border-0" aria-label="Sort by">
                        @foreach(['created_at,desc' => 'Newest first', 'created_at,asc' => 'Oldest first', 'discount_price,asc' => 'Price: Low to High', 'discount_price,desc' => 'Price: High to Low', 'stock,asc' => 'Stock: Low to High', 'name,asc' => 'Name: A–Z'] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>


    <!-- ================= Table view ================= -->
    <div id="tableView" class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle admin-table mb-0 products-data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th class="d-none d-md-table-cell">Category</th>
                        <th>Price</th>
                        <th class="d-none d-sm-table-cell">Stock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="products-table">
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= Grid view ================= -->
    <div id="gridView" class="d-none">
        <div class="row g-3 products-grid">
        </div>
    </div>

    <!-- Empty state -->
    <div id="emptyView" class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center py-5">
            <div class="empty-badge mx-auto mb-3"><i class="bi bi-box-seam"></i></div>
            <h2 class="h4">No products found</h2>
            <p class="text-secondary mb-4">Add your first product to start selling.</p>
            <a href="/admin/products/create" class="btn-vk btn-primary-vk"><i class="bi bi-plus-lg"></i> Add Product</a>
        </div>
    </div>
    @endsection

    @section('script')
    <script>
        let products = [];
        let stockFilterProducts = [];

        let activeView = '.products-table';
        try {
            activeView = localStorage.getItem('adminProductsView') || '.products-table';
        } catch (e) {}
        $(function() {
            /* ---- Table / grid view toggle (remembered) ---- */
            const setView = (view) => {
                $('#tableView').toggleClass('d-none', view !== '.products-table');
                $('#gridView').toggleClass('d-none', view !== '.products-grid');
                $('.view-btn').removeClass('active').filter(`[data-view="${view}"]`).addClass('active');
                try {
                    localStorage.setItem('adminProductsView', view);
                    activeView = view;
                } catch (e) {}
            };

            setView(activeView);
            $('.view-btn').on('click', function() {
                setView($(this).data('view'));

                updateProductsList();
            });
        });










        const getProductCard = (ele) => {
            if (activeView == ".products-table") {
                return `
                    <tr class="product-${ele.id}">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                ${ele.image?
                                `${(ele.image).includes("https://")?`<img src="${ele.image}" alt="" class="prod-img" loading="lazy">`:`<img src="http://localhost:8000/storage/${ele.image}" alt="" class="prod-img" loading="lazy">`}`
                                :
                                `<span class="prod-img prod-img-ph"><i class="bi bi-image"></i></span>`
                                }
                                <div class="min-w-0">
                                    <div class="fw-semibold prod-name">${ele.name}</div>
                                    <small class="text-secondary">ID #${ele.id}</small>
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell"><span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">${ele.category.name}</span></td>
                        <td>
                            <div class="fw-bold">₹${ele.discount_price}</div>
                            <small class="text-secondary text-decoration-line-through">₹${ele.price}</small>
                            <small class="text-success fw-semibold ms-1">${ele.discount}% off</small>
                        </td>
                        <td class="d-none d-sm-table-cell">
                            <span class="badge rounded-pill bg-${(ele.stock<=0)?"danger":((ele.stock<=5)?"warning":"success")}-subtle text-${(ele.stock<=0)?"danger":((ele.stock<=5)?"warning":"success")}-emphasis">
                            ${(ele.stock<=0)?"Out of stock":((ele.stock<=5)?"Low stock":"In stock")}
                            </span>
                            <div class="small text-secondary mt-1">${ele.stock} units</div>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="/admin/products/product-details/${ele.id}" target="_blank" class="action-btn" title="View in store" aria-label="View in store"><i class="bi bi-eye"></i></a>
                            <a href="/admin/products/${ele.id}/edit" class="action-btn" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="action-btn danger delete-product" data-name="${ele.name}" data-id="${ele.id}" title="Delete" aria-label="Delete"><i class="bi bi-trash3"></i></button>
                        </td>
                    </tr>`;
            }

            return `
                <div class="col-6 col-md-4 col-xl-3 product-${ele.id}">
                    <div class="card border-0 shadow-sm rounded-4 h-100 product-tile">
                        <div class="tile-img">
                            ${ele.image?
                            `${(ele.image).includes("https://")?`<img src="${ele.image}" alt="" class="prod-img" loading="lazy">`:`<img src="http://localhost:8000/storage/${ele.image}" alt="" class="prod-img" loading="lazy">`}`
                            :
                            `<span class="tile-ph"><i class="bi bi-image"></i></span>`}

                            <span class="badge rounded-pill bg-${(ele.stock<=0)?"danger":((ele.stock<=5)?"warning":"success")}-subtle text-${(ele.stock<=0)?"danger":((ele.stock<=5)?"warning":"success")}-emphasis tile-stock">
                            ${(ele.stock<=0)?"Out of stock":((ele.stock<=5)?"Low stock":"In stock")}
                            </span>
                            ${(ele.discount > 0)??`<span class="badge rounded-pill text-bg-danger tile-off">-${ele.discount}%</span>`}
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <small class="text-uppercase fw-semibold text-secondary">${ele.category.name}</small>
                            <h3 class="h6 my-1 tile-title">${ele.name}</h3>
                            <div class="mb-3">
                                <strong>₹${ele.discount_price}</strong>
                                ${(ele.discount > 0)??`<small class="text-secondary text-decoration-line-through ms-1">₹${ele.price}</small>`}
                                <div class="small text-secondary">${ele.stock } units · ID #${ele.id }</div>
                            </div>
                            <div class="d-flex gap-2 mt-auto">
                                <a href="/admin/products/${ele.id }/edit" class="btn btn-sm btn-light border flex-grow-1 rounded-pill"><i class="bi bi-pencil"></i> Edit</a>
                                <a href="/product-details/${ele.id}" target="_blank" class="action-btn" title="View in store" aria-label="View in store"><i class="bi bi-eye"></i></a>
                                <button type="button" class="action-btn danger delete-product" data-name="${ele.name}" data-id="${ele.id}" title="Delete" aria-label="Delete"><i class="bi bi-trash3"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }


        const updateProductsList = () => {
            $(activeView).show().empty();

            if (products && products.length <= 0) {
                $("#tableView, #gridView").hide();
                $("#emptyView").show();

                return;
            }
            if (stockFilterProducts.length > 0) {
                stockFilterProducts.map((ele) => {
                    $(activeView).append(getProductCard(ele));
                });
            } else {
                products.map((ele) => {
                    $(activeView).append(getProductCard(ele));
                });
            }
        }


        const sendAjaxRequest = async (route, data = "") => {
            stockFilterProducts = [];
            $("#tableView, #gridView").show();
            $("#emptyView").hide();

            $(activeView).empty().append(`
                    <td class="w-100" colspan="6">
                        <div class="d-flex justify-content-center text-center m-auto">
                            <div class="spinner-border" style="width: 3rem; height: 3rem;" role="status">
                              <span class="visually-hidden">Loading…</span>
                            </div>
                        </div>
                    </td>
                `);

            await $.ajax({
                url: `${route}`,
                method: "GET",
                data: data,
                success: function(res) {
                    products = res;
                    updateProductsList();
                }
            });
        }


        const applyFilter = () => {
            let search = $("input[name='search']").val();
            let category = $("select[name='category']").val();
            let stock = $("select[name='stock']").val();
            let sort = $("select[name='sort']").val();

            sendAjaxRequest("{{ route('admin.products.filter') }}", {
                search,
                category,
                stock,
                sort
            });
        }

        $(document).ready(function() {
            sendAjaxRequest("{{ route('admin.allproducts') }}");

            // Stock Filter
            $(".stock-filter").click(function() {
                stockFilterProducts = [];
                $(".stock-filter").children("button").removeClass("active");
                $(this).children("button").addClass("active");

                $(activeView).show().empty();

                let route = $(this).attr("data-route");
                if (route == "allproducts")
                    stockFilterProducts = products.filter((ele) => {
                        $(activeView).append(getProductCard(ele));
                        return ele;
                    });
                if (route == "instockproducts")
                    stockFilterProducts = products.filter((ele) => {
                        if (ele.stock > 0) $(activeView).append(getProductCard(ele));
                        return (ele.stock) > 0;
                    });
                if (route == "lowstockproducts")
                    stockFilterProducts = products.filter((ele) => {
                        if (ele.stock > 0 && ele.stock < 6) $(activeView).append(getProductCard(ele));
                        return ((ele.stock) > 0 && (ele.stock) < 6);
                    });
                if (route == "outstockproducts")
                    stockFilterProducts = products.filter((ele) => {
                        if (ele.stock <= 0) $(activeView).append(getProductCard(ele));
                        return (ele.stock) <= 0;
                    });
            });

            // Other Filters
            $(".apply-filter").click(function() {
                applyFilter();

                $(".reset-filter").click(function() {
                    sendAjaxRequest("{{ route('admin.allproducts') }}");
                });
            });

            $(document).on("click", ".delete-product", async function() {
                let product_id = $(this).attr("data-id");
                let name = $(this).attr("data-name");

                if (confirm(`Are you sure to delete: ${name}?`)) {
                    await $.ajax({
                        url: "{{ route('admin.product.delete') }}",
                        method: "DELETE",
                        data: {
                            product_id
                        },
                        success: function(res) {
                            if (res && res.status) {
                                $(`.product-${product_id}`).remove();
                                showToast(res.message, "success");
                            } else
                                showToast(res.message, "danger");
                        }
                    });
                }
            });
        });
    </script>
    @endsection