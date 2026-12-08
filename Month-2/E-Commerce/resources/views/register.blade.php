@extends('user.layout')

@section("title")
<title>Register | VoltKart Electronics Store</title>
@endsection

@section("styles")
@vite(["resources/css/index.css", "resources/css/layout.css", "resources/css/auth.css"])
@endsection


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@section("main-content")
<main>
    <section class="section auth-section">
        <div class="container">
            <div class="auth-card">

                <div class="auth-visual">
                    <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=900&q=80" alt="Electronics gadgets on a desk">
                    <div>
                        <h2>Join VoltKart today</h2>
                        <p>Create your account to shop the latest electronics.</p>
                    </div>
                </div>

                <div class="auth-form-wrap">

                    @if(session("success"))
                    <div class="alert alert-success">
                        <li>{{ session("success") }}</li>
                    </div>
                    @endif
                    @error("error")
                    <p class="alert alert-danger px-2">{{ $message }}</p>
                    @enderror

                    <h1 class="auth-title">Create Account</h1>
                    <p class="auth-subtitle">Fill in your details to get started.</p>

                    <form class="registration-form" action="/auth/register" method="post">
                        <div class="row g-3">
                            <div class="col-sm-6 form-field">
                                <label for="first_name">First Name</label>
                                <div class="input-wrap">
                                    <i class="bi bi-person"></i>
                                    <input value="{{ old("first_name") }}" type="text" id="first_name" name="first_name" placeholder="John" maxlength="100" autocomplete="given-name" required />
                                    @error("first_name")
                                    <p class="text-danger fg-danger text-sm px-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6 form-field">
                                <label for="last_name">Last Name</label>
                                <div class="input-wrap">
                                    <i class="bi bi-person"></i>
                                    <input value="{{ old("last_name") }}" type="text" id="last_name" name="last_name" placeholder="Doe" maxlength="100" autocomplete="family-name" required />
                                    @error("last_name")
                                    <p class="text-danger fg-danger text-sm px-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 form-field">
                                <label for="email">Email Address</label>
                                <div class="input-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input value="{{ old("email") }}" type="email" id="email" name="email" placeholder="you@example.com" maxlength="150" autocomplete="email" required />
                                    @error("email")
                                    <p class="text-danger fg-danger text-sm px-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 form-field">
                                <label for="phone">Phone Number</label>
                                <div class="input-wrap">
                                    <i class="bi bi-telephone"></i>
                                    <input value="{{ old("phone") }}" type="tel" id="phone" name="phone" placeholder="+91 98765 43210" maxlength="15" pattern="[0-9+]{7,15}" title="Enter 7 to 15 digits (a leading + is allowed)" autocomplete="tel" required />
                                    @error("phone")
                                    <p class="text-danger fg-danger text-sm px-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 form-field">
                                <label for="password">Password</label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock"></i>
                                    <input value="{{ old("password") }}" type="password" id="password" name="password" placeholder="Minimum 8 characters" minlength="8" autocomplete="new-password" required />
                                    @error("password")
                                    <p class="text-danger fg-danger text-sm px-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-vk btn-primary-vk auth-submit">Register </button>
                    </form>

                    <p class="auth-switch">Already have an account? <a href="/login">Login</a></p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection