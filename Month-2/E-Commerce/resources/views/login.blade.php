@extends('user.layout')

@section("title")
<title>Login | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/auth.css"])
@endsection


@section("main-content")
<main>
    <section class="section auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-visual">
                    <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=900&q=80" alt="Electronics gadgets on a desk">
                    <div>
                        <h2>Welcome back</h2>
                        <p>Login to continue shopping the latest electronics.</p>
                    </div>
                </div>

                <div class="auth-form-wrap">
                    @error("error")
                    <p class="alert alert-danger px-2">{{ $message }}</p>
                    @enderror

                    <h1 class="auth-title">Login</h1>
                    <p class="auth-subtitle">Enter your email and password to continue.</p>

                    <form class="login-form" action="/auth/login" method="post">
                        <div class="row g-3">
                            <div class="col-12 form-field">
                                <label for="email">Email Address</label>
                                <div class="input-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" id="email" name="email" placeholder="you@example.com" maxlength="150" autocomplete="email" required />
                                    @error("email")
                                    <p class="text-danger fg-danger text-sm px-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 form-field">
                                <label for="password">Password</label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required />
                                    @error("password")
                                    <p class="text-danger fg-danger text-sm px-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-vk btn-primary-vk auth-submit">Login</button>
                    </form>

                    <p class="auth-switch">Don't have an account? <a href="/register">Register</a></p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection