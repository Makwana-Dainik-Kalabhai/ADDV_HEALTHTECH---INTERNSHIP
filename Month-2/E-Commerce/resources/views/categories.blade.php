@extends("user.layout")

@section("title")
<title>All Categories | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/categories.css"])
@endsection

@section("main-content")
<main>
    <!-- Hero -->
    <section class="cat-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-3">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Categories</li>
                </ol>
            </nav>
            <h1>Explore All <span>Categories</span></h1>
            <p class="lead mb-0">From flagship phones to gaming gear — everything organised by department so you can find the right tech faster.</p>

            <div class="cat-stats">
                <div><strong>{{ sizeof($categories) }}</strong><span>Categories</span></div>
                <div><strong>{{ sizeof($products) }}</strong><span>Products</span></div>
                <div><strong>{{ $products->pluck("brand")->unique()->count() }}</strong><span>Top brands</span></div>
            </div>

            <nav class="cat-jump" aria-label="Jump to section">
                <a href="/shop?search="><i class="bi bi-stars"></i> Featured</a>

                @foreach ($products->pluck('category')->unique("department") as $ind=>$department)
                <a href="/shop?search={{ $department["department"] }}"><i class="bi bi-bookmark"></i> {{ $department["department"] }}</a>
                @endforeach
            </nav>
        </div>
    </section>

    <!-- Departments -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Browse by department</span>
                <h2>Everything, Organised</h2>
                <p>Four departments, eleven categories — pick a place to start.</p>
            </div>


            @foreach ($products->pluck('category')->unique("department") as $ind=>$department)
            <div class="row g-3 g-lg-4 mb-4 mb-lg-5 cat-block">
                <div class="col-lg-4">
                    <div class="dept-panel">
                        <span class="dept-num">Department 0{{ $loop->iteration }}</span>
                        <div class="dept-icon"><i class="bi bi-phone"></i></div>
                        <h3>{{ $department["department"] }}</h3>
                        <p>{{ $department["description"] }}</p>
                        <div class="dept-meta">{{ $categories->where("department", $department["department"])->count() }} categories · 430+ products</div>
                        <a href="/shop?search={{ $department["department"] }}" class="btn-vk btn-accent-vk btn-sm-vk">Shop Department <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="d-flex flex-column gap-3">
                        @foreach ($categories as $category)
                        @if($category["department"]==$department["department"])
                        <article class="card-vk cat-row d-flex align-items-center gap-3">
                            <img class="cat-thumb" src="{{ $category['image'] }}" alt="" loading="lazy">
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <h4><a href="/shop?search={{ $category["name"] }}" class="stretched-link text-reset text-decoration-none">{{ $category["name"] }}</a></h4>
                                </div>
                                <p class="cat-desc">{{ $category["description"] }}</p>
                                <div class="d-none d-sm-flex flex-wrap gap-1"><span class="badge rounded-pill cat-chip">{{ $category["slug"] }}</span></div>
                            </div>
                            <span class="cat-go"><i class="bi bi-arrow-right"></i></span>
                        </article>
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Call to action -->
    <section class="pb-5">
        <div class="container">
            <div class="cat-cta">
                <h2>Can't find what you're looking for?</h2>
                <p>Browse our full catalogue or reach out — our experts are happy to help you choose.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="/shop" class="btn-vk btn-accent-vk">Browse All Products <i class="bi bi-arrow-right"></i></a>
                    <a href="#contact" class="btn-vk btn-outline-vk"><i class="bi bi-headset"></i> Contact Support</a>
                </div>
            </div>
        </div>
    </section>

</main>
@endsection