@extends("user.layout")

@section("title")
<title>About Us | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/about.css"])
@endsection

@section("main-content")
<main>

    <!-- Hero -->
    <section class="about-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-3">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </nav>
            <span class="badge rounded-pill text-bg-light mb-3 px-3 py-2"><i class="bi bi-lightning-charge-fill text-warning"></i> About VoltKart</span>
            <h1>Powering your digital life, <span>one gadget at a time</span></h1>
            <p class="lead">We're an electronics store built on a simple idea: genuine products, honest prices and service that treats you like family.</p>
            <div class="d-flex flex-wrap gap-3">
                <a href="shop.html" class="btn-vk btn-accent-vk">Shop Now <i class="bi bi-arrow-right"></i></a>
                <a href="#contact" class="btn-vk btn-outline-vk"><i class="bi bi-headset"></i> Contact Us</a>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="about-stats">
        <div class="container">
            <div class="row g-3 g-lg-4">
                <div class="col-6 col-lg-3">
                    <div class="card-vk stat-card">
                        <div class="stat-icon"><i class="bi bi-people"></i></div>
                        <span class="stat-num">50K+</span><span class="stat-label">Happy customers</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk stat-card">
                        <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                        <span class="stat-num">2,000+</span><span class="stat-label">Products</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk stat-card">
                        <div class="stat-icon"><i class="bi bi-award"></i></div>
                        <span class="stat-num">50+</span><span class="stat-label">Top brands</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk stat-card">
                        <div class="stat-icon"><i class="bi bi-star"></i></div>
                        <span class="stat-num">4.8★</span><span class="stat-label">Average rating</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our story -->
    <section class="section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="story-img-wrap">
                        <img class="story-img" src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1000&q=80" alt="The VoltKart team working together" loading="lazy">
                        <div class="story-badge"><strong>Since 2018</strong><span>Serving tech lovers</span></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="eyebrow section-eyebrow badge rounded-pill text-bg-light text-primary mb-3 px-3 py-2">Our Story</span>
                    <h2 class="mb-3">From a small Mumbai shop to a store trusted by thousands</h2>
                    <p class="text-secondary">VoltKart began in 2018 with a handful of products and a big promise — to make buying electronics simple, safe and fair. Too many shoppers were facing fake products, confusing prices and no help after the sale.</p>
                    <p class="text-secondary">Today we bring together 2,000+ products from 50+ trusted brands, delivered across India with genuine warranty and a support team that's always a message away.</p>
                    <ul class="story-list list-unstyled mt-3 mb-4">
                        <li><i class="bi bi-check-circle-fill"></i> 100% genuine, brand-warranty products</li>
                        <li><i class="bi bi-check-circle-fill"></i> Transparent pricing with no hidden charges</li>
                        <li><i class="bi bi-check-circle-fill"></i> Easy 10-day returns and fast refunds</li>
                    </ul>
                    <a href="shop.html" class="btn-vk btn-primary-vk">Explore Our Products <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & vision -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Why we exist</span>
                <h2>Our Mission &amp; Vision</h2>
                <p>What drives us every single day.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-md-6">
                    <div class="card-vk mv-card mv-dark">
                        <div class="mv-icon"><i class="bi bi-bullseye"></i></div>
                        <h3>Our Mission</h3>
                        <p class="mb-0">To make the latest technology accessible to everyone by offering genuine products at honest prices, backed by service people can rely on.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card-vk mv-card">
                        <div class="mv-icon"><i class="bi bi-eye"></i></div>
                        <h3>Our Vision</h3>
                        <p class="text-secondary mb-0">To become India's most trusted electronics destination — a place where every customer feels confident about what they buy and who they buy it from.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="section">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Our values</span>
                <h2>What We Stand For</h2>
                <p>The principles behind every order we ship.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-6 col-lg-3">
                    <div class="card-vk value-card">
                        <div class="value-icon"><i class="bi bi-patch-check"></i></div>
                        <h3>Genuine Products</h3>
                        <p>Every item is sourced directly from brands and authorised partners.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk value-card">
                        <div class="value-icon"><i class="bi bi-cash-coin"></i></div>
                        <h3>Honest Pricing</h3>
                        <p>Fair prices, clear offers and no surprises at checkout.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk value-card">
                        <div class="value-icon"><i class="bi bi-heart"></i></div>
                        <h3>Customer First</h3>
                        <p>Friendly 24/7 support that goes the extra mile for you.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk value-card">
                        <div class="value-icon"><i class="bi bi-lightning-charge"></i></div>
                        <h3>Fast Delivery</h3>
                        <p>Quick, safe shipping so your gadgets reach you on time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Journey -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Our journey</span>
                <h2>Milestones Along the Way</h2>
                <p>A few moments we're proud of.</p>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <span class="timeline-year">2018</span>
                    <h3>VoltKart is born</h3>
                    <p>We open our first store in Mumbai with a small range of phones and accessories.</p>
                </div>
                <div class="timeline-item">
                    <span class="timeline-year">2020</span>
                    <h3>Online store goes live</h3>
                    <p>We launch pan-India delivery and welcome our first 10,000 online customers.</p>
                </div>
                <div class="timeline-item">
                    <span class="timeline-year">2022</span>
                    <h3>25,000 happy customers</h3>
                    <p>Partnerships with 30+ leading brands bring laptops, audio and gaming under one roof.</p>
                </div>
                <div class="timeline-item">
                    <span class="timeline-year">2024</span>
                    <h3>24/7 customer support</h3>
                    <p>Our dedicated support team begins helping customers around the clock.</p>
                </div>
                <div class="timeline-item">
                    <span class="timeline-year">2026</span>
                    <h3>2,000+ products, 50K+ customers</h3>
                    <p>Today we serve tech lovers across India — and we're only getting started.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="section">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Our people</span>
                <h2>Meet the Team</h2>
                <p>The people who make VoltKart tick.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-6 col-lg-3">
                    <div class="card-vk team-card">
                        <div class="team-avatar" aria-hidden="true">AM</div>
                        <h3 class="h6 mb-1">Aarav Mehta</h3>
                        <div class="team-role">Founder &amp; CEO</div>
                        <div class="team-social">
                            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk team-card">
                        <div class="team-avatar" aria-hidden="true">PN</div>
                        <h3 class="h6 mb-1">Priya Nair</h3>
                        <div class="team-role">Head of Customer Experience</div>
                        <div class="team-social">
                            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk team-card">
                        <div class="team-avatar" aria-hidden="true">RI</div>
                        <h3 class="h6 mb-1">Rohan Iyer</h3>
                        <div class="team-role">Chief Technology Officer</div>
                        <div class="team-social">
                            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card-vk team-card">
                        <div class="team-avatar" aria-hidden="true">SK</div>
                        <h3 class="h6 mb-1">Sneha Kulkarni</h3>
                        <div class="team-role">Head of Product</div>
                        <div class="team-social">
                            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-heading text-center">
                <span class="eyebrow">Testimonials</span>
                <h2>Loved by Our Customers</h2>
                <p>Don't just take our word for it.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-md-4">
                    <div class="card-vk testimonial">
                        <div class="quote-icon"><i class="bi bi-quote"></i></div>
                        <div class="stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p class="text-secondary">Ordered a laptop on Monday and it arrived in three days, perfectly packed. Genuine warranty and great price.</p>
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <div class="testimonial-avatar">AS</div>
                            <div><strong class="d-block">Aarav Shah</strong><small class="text-secondary">Ahmedabad</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-vk testimonial">
                        <div class="quote-icon"><i class="bi bi-quote"></i></div>
                        <div class="stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                        <p class="text-secondary">Support helped me pick the right headphones and even followed up after delivery. Truly customer first.</p>
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <div class="testimonial-avatar">PM</div>
                            <div><strong class="d-block">Priya Mehta</strong><small class="text-secondary">Pune</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-vk testimonial">
                        <div class="quote-icon"><i class="bi bi-quote"></i></div>
                        <div class="stars mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                        <p class="text-secondary">Returns were hassle-free when my order had a minor issue. Refund came through in two days. Will shop again.</p>
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <div class="testimonial-avatar">RK</div>
                            <div><strong class="d-block">Rohan Kapoor</strong><small class="text-secondary">Delhi</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to action -->
    <section class="section">
        <div class="container">
            <div class="about-cta">
                <h2>Ready to find your next favourite gadget?</h2>
                <p>Join 50,000+ happy customers and discover the latest electronics at the best prices.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="shop.html" class="btn-vk btn-accent-vk">Start Shopping <i class="bi bi-arrow-right"></i></a>
                    <a href="categories.html" class="btn-vk btn-outline-vk">Browse Categories</a>
                </div>
            </div>
        </div>
    </section>

</main>
@endsection