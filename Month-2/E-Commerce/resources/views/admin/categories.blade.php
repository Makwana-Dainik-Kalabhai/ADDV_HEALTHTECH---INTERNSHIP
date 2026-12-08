{{-- resources/views/admin/categories/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Categories')

@section('styles')
@vite(['resources/css/admin/products.css', 'resources/css/admin/categories.css'])
@endsection

@section('main-content')
@php

$counts ??= ['total' => sizeof($categories), 'with_categories' => $categories->where("products_count", ">", 0)->count(), 'empty' => $categories->where("products_count", "<=", 0)->count(),];
    $hasFilters = (bool) (request('q') || request('filter'));
    @endphp

    <!-- Heading -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="/admin" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Categories</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0">Categories <small class="fs-6 fw-normal text-secondary">({{ sizeof($categories) }})</small></h1>
        </div>
        <a href="/admin/categories/add" type="button" class="btn-vk btn-primary-vk btn-sm-vk open-category-modal" data-mode="create">
            <i class="bi bi-plus-lg"></i> Add Category
        </a>
    </div>


    <!-- Quick filters -->
    <div class="row g-3 mb-4">
        @foreach([
        ['All categories', $counts['total'], '', 'bi-grid', 'primary'],
        ['With categories', $counts['with_categories'], 'used', 'bi-box-seam', 'success'],
        ['Empty categories', $counts['empty'], 'empty', 'bi-inbox', 'warning'],
        ] as $ind=>[$label, $count, $key, $icon, $tone])
        <div class="col-12 col-sm-4 category-filter category-filter-{{ $ind }}">
            <button class="w-100 mini-stat card border-0 shadow-sm rounded-4 text-decoration-none {{ request('filter', '') === $key ? 'active' : '' }}">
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

    <!-- Search, sort, view toggle -->
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="search" name="search" class="form-control bg-light border-0" placeholder="Search categories by name" aria-label="Search categories">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <select name="sort" class="form-select bg-light border-0" aria-label="Sort by">
                        @foreach(['name,asc' => 'Name: A–Z', 'created_at,desc' => 'Newest first', 'created_at,asc' => 'Oldest first'] as $value => $label)
                        <option value="{{ $value }}" {{ request('sort', 'name') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn-vk btn-primary-vk btn-sm-vk flex-grow-1 apply-filter">Apply</button>
                    <button class="btn-vk btn-light-vk btn-sm-vk reset-filter" title="Reset filters" aria-label="Reset filters"><i class="bi bi-x-lg"></i></button>

                    <div class="btn-group" role="group" aria-label="Switch view">
                        <button type="button" class="btn btn-light border view-btn active" data-view=".categories-table" title="Table view"><i class="bi bi-list-ul"></i></button>
                        <button type="button" class="btn btn-light border view-btn" data-view=".categories-grid" title="Grid view"><i class="bi bi-grid-3x3-gap"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= Table view ================= -->
    <div id="tableView" class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle admin-table mb-0">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th class="d-none d-lg-table-cell">Description</th>
                        <th>Categories</th>
                        <th class="d-none d-md-table-cell">Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="categories-table">
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= Grid view ================= -->
    <div id="gridView" class="row g-3 categories-grid">
    </div>

    <!-- Empty state -->
    <div id="emptyView" class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center py-5">
            <div class="empty-badge mx-auto mb-3"><i class="bi {{ $hasFilters ? 'bi-search' : 'bi-grid' }}"></i></div>
            <h2 class="h4">{{ $hasFilters ? 'No categories match your search' : 'No categories yet' }}</h2>
            <p class="text-secondary mb-4">{{ $hasFilters ? 'Try a different search or clear the filters.' : 'Create your first category to organise your categories.' }}</p>
            @if($hasFilters)
            <a href="/admin/categories" class="btn-vk btn-light-vk">Clear filters</a>
            @else
            <button type="button" class="btn-vk btn-primary-vk open-category-modal" data-mode="create"><i class="bi bi-plus-lg"></i> Add Category</button>
            @endif
        </div>
    </div>

    @endsection


    @section('script')
    <script>
        let categories = [];
        let stockFilterCategory = [];

        let activeView = '.categories-table';
        try {
            activeView = localStorage.getItem('adminCategoriesView') || '.categories-table';
        } catch (e) {}
        $(function() {
            /* ---- Table / grid view toggle (remembered) ---- */
            const setView = (view) => {
                $('#tableView').toggleClass('d-none', view !== '.categories-table');
                $('#gridView').toggleClass('d-none', view !== '.categories-grid');
                $('.view-btn').removeClass('active').filter(`[data-view="${view}"]`).addClass('active');
                try {
                    localStorage.setItem('adminCategoriesView', view);
                    activeView = view;
                } catch (e) {}
            };

            setView(activeView);
            $('.view-btn').on('click', function() {
                setView($(this).data('view'));

                updateCategoriesList();
            });
        });










        const getCategoryCard = (ele) => {
            if (activeView == ".categories-table") {
                return `
                <tr class="category-${ele.id}">
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            ${ele.image?
                                (((ele.image).includes("https://"))?
                                `<img src="${ele.image}" alt="${ele.name}" class="cat-img" loading="lazy">`
                                :`<img src="http://localhost:8000/storage/${ele.image}" alt="${ele.name}" class="cat-img" loading="lazy">`)
                            :`<span class="cat-img cat-img-ph"><i class="bi bi-grid"></i></span>`}

                            <div>
                                <div class="fw-semibold">${ele.name}</div>
                                <small class="text-secondary">ID #${ele.id}</small>
                            </div>
                        </div>
                    </td>
                    <td class="d-none d-lg-table-cell">
                        <p class="cat-desc">${ele.description}</p>
                    </td>
                    <td>
                        <a href="/admin/categories?category=${ele.id}" class="text-decoration-none">
                            <span class="badge rounded-pill ${ele.products_count > 0 ? 'bg-primary-subtle text-primary-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }">${ele.products_count} products</span>
                        </a>
                    </td>
                    <td class="d-none d-md-table-cell text-secondary">${new Date(ele.created_at).toLocaleDateString()}</td>
                    <td class="text-end text-nowrap">
                        <a href="/admin/categories/${ele.id}/edit" type="button" class="action-btn"
                            title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="action-btn danger delete-category" data-id="${ele.id}" data-name="${ele.name}" title="Delete" aria-label="Delete"><i class="bi bi-trash3"></i></button>
                    </td>
                </tr>`;
            }

            return `
            <div class="col-6 col-md-4 col-xl-3 category-${ele.id}">
                <div class="card border-0 shadow-sm rounded-4 h-100 cat-tile">
                    <div class="cat-tile-head">
                        ${ele.image?
                            (((ele.image).includes("https://"))?
                                `<img src="${ele.image}" alt="${ele.name}" class="cat-img" loading="lazy">`
                                :`<img src="http://localhost:8000/storage/${ele.image}" alt="${ele.name}" class="cat-img" loading="lazy">`)
                        :`<i class="bi bi-grid"></i>`}
                        
                        <span class="badge rounded-pill text-bg-light cat-tile-count">${ele.products_count} products</span>
                    </div>
                    <div class="card-body p-3 d-flex flex-column">
                        <h3 class="h6 mb-1">${ele.name}</h3>
                        <p class="cat-desc mb-3">${ele.description?ele.description: 'No description' }</p>
                        <div class="d-flex gap-2 mt-auto">
                            <a href="/admin/categories/${ele.id}/edit" type="button" class="btn btn-sm btn-light border flex-grow-1 rounded-pill"><i class="bi bi-pencil"></i> Edit</a>
                            <button type="button" class="action-btn danger delete-category" data-id="${ele.id}" data-name="${ele.name}" title="Delete" aria-label="Delete"><i class="bi bi-trash3"></i></button>
                        </div>
                    </div>
                </div>
            </div>
            `;
        }


        const updateCategoriesList = () => {
            $(activeView).show().empty();

            if (categories && categories.length <= 0) {
                $("#tableView, #gridView").hide();
                $("#emptyView").show();

                return;
            }

            if (stockFilterCategory.length > 0) {
                stockFilterCategory.map((ele) => {
                    $(activeView).append(getCategoryCard(ele));
                });
            } else {
                categories.map((ele) => {
                    $(activeView).append(getCategoryCard(ele));
                });
            }
        }


        const sendAjaxRequest = async (route, data = "") => {
            stockFilterCategory = [];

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
                    categories = res;
                    updateCategoriesList();
                }
            });
        }


        const applyFilter = () => {
            let search = $("input[name='search']").val();
            let sort = $("select[name='sort']").val();

            sendAjaxRequest("{{ route('admin.categories.filter') }}", {
                search,
                sort
            });
        }

        $(document).ready(function() {
            sendAjaxRequest("{{ route('admin.categories') }}");

            // Category Filter
            $(".category-filter").click(function() {
                $(".category-filter").children("button").removeClass("active");
                $(this).children("button").addClass("active");
                $(activeView).show().empty();
            });
            $(".category-filter-0").click(function() {
                stockFilterCategory = categories.filter((ele) => {
                    $(activeView).append(getCategoryCard(ele));
                    return ele;
                });
            });
            $(".category-filter-1").click(function() {
                stockFilterCategory = categories.filter((ele) => {
                    if (ele.products_count > 0) $(activeView).append(getCategoryCard(ele));
                    return ele.products_count > 0;
                });
            });
            $(".category-filter-2").click(function() {
                stockFilterCategory = categories.filter((ele) => {
                    if (ele.products_count <= 0) $(activeView).append(getCategoryCard(ele));
                    return ele.products_count <= 0;
                });
            });



            // Other Filters
            $(".apply-filter").click(function() {
                applyFilter();

                $(".reset-filter").click(function() {
                    sendAjaxRequest("{{ route('admin.categories') }}");
                });
            });

            $(document).on("click", ".delete-category", async function() {
                let category_id = $(this).attr("data-id");
                let name = $(this).attr("data-name");

                if (confirm(`Are you sure to delete: ${name}?`)) {
                    await $.ajax({
                        url: "{{ route('admin.category.delete') }}",
                        method: "DELETE",
                        data: {
                            category_id
                        },
                        success: function(res) {
                            console.log(res);
                            if (res && res.status) {
                                $(`.category-${category_id}`).remove();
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