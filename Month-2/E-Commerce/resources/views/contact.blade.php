@extends("user.layout")

@section("title")
<title>Contact Us | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/forms.css", "resources/css/contact.css"])
@endsection

@section("main-content")
<main>
    <!-- Hero -->
    <section class="contact-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-3">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
            <h1>We'd love to <span>hear from you</span></h1>
            <p class="lead">Questions about an order, a product or anything else? Send us a message and our team will get back to you shortly.</p>
        </div>
    </section>

    <!-- Info + form -->
    <section class="contact-wrap">
        <div class="container pb-5">
            <div class="contact-card">

                <!-- Contact details -->
                <div class="contact-info">
                    <h2>Get in touch</h2>
                    <p class="mb-4">Reach us through any of these channels, or use the form and we'll reply within one business day.</p>

                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                        <div>
                            <h3>Visit us</h3>
                            <p>21 Tech Park Road, Andheri East,<br>Mumbai 400093</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-telephone"></i></div>
                        <div>
                            <h3>Call us</h3>
                            <a href="tel:+919876543210">+91 98765 43210</a>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="bi bi-envelope"></i></div>
                        <div>
                            <h3>Email us</h3>
                            <a href="mailto:support@voltkart.example">support@voltkart.example</a>
                        </div>
                    </div>
                    <div class="info-item mb-0">
                        <div class="info-icon"><i class="bi bi-clock"></i></div>
                        <div>
                            <h3>Working hours</h3>
                            <p>Mon – Sat: 9:00 AM – 8:00 PM<br>Sunday: 10:00 AM – 6:00 PM</p>
                        </div>
                    </div>

                    <div class="contact-social">
                        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <!-- Form -->
                <div class="contact-form-wrap">
                    @if(session("success"))
                    <div class="alert alert-success ps-4 py-2">
                        <li>{{ session("success") }}</li>
                    </div>
                    @endif

                    <h2>Send us a message</h2>
                    <p>Fill in the form below and we'll be in touch.</p>

                    <div id="contactSuccess" class="alert alert-success d-none d-flex align-items-center gap-2" role="status">
                        <i class="bi bi-check-circle-fill"></i>
                        <div><strong>Message sent!</strong> Thanks for reaching out — we'll get back to you soon.</div>
                    </div>

                    <form id="contactForm" action="/contact" method="post" novalidate>
                        <div class="row g-3">

                            <div class="col-12 form-field">
                                <label for="name">Name</label>
                                <div class="input-wrap">
                                    <i class="bi bi-person"></i>
                                    <input type="text" id="name" name="name" placeholder="Your full name" maxlength="100" autocomplete="name" required>
                                </div>
                                @error("name")
                                <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-12 form-field">
                                <label for="email">Email</label>
                                <div class="input-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" id="email" name="email" placeholder="Your email address" maxlength="100" autocomplete="name" required>
                                </div>
                                @error("email")
                                <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-12 form-field">
                                <label for="title">Message Title</label>
                                <div class="input-wrap">
                                    <i class="bi bi-chat-square-text"></i>
                                    <input type="text" id="title" name="title" placeholder="e.g. Question about my order" maxlength="150" required>
                                </div>
                                @error("title")
                                <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="col-12 form-field">
                                <div class="d-flex justify-content-between align-items-end">
                                    <label for="message">Message</label>
                                    <span class="char-count mb-1" id="charCount">0 / 500</span>
                                </div>
                                <div class="input-wrap is-textarea">
                                    <i class="bi bi-pencil-square"></i>
                                    <textarea id="message" name="message" placeholder="Write your message here…" minlength="10" maxlength="500" required></textarea>
                                </div>
                                @error("message")
                                <p class="text-danger fg-danger text-sm px-2 py-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        <button type="submit" class="btn-vk btn-primary-vk w-100 mt-4 py-3"><i class="bi bi-send"></i> Send Message</button>
                    </form>
                </div>

            </div>
        </div>
    </section>
</main>
@endsection