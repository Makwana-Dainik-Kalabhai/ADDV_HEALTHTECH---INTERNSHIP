@php
$active = fn($pattern) => request()->is($pattern) ? 'active' : '';
$admin = Auth::user();
$adminName = trim(($admin->first_name ?? 'Admin') . ' ' . ($admin->last_name ?? ''));
$initials = strtoupper(substr($admin->first_name ?? 'A', 0, 1) . substr($admin->last_name ?? '', 0, 1));
$pendingOrders = $pendingOrders ?? 0;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | VoltKart Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <link rel="stylesheet" href="https://cdn.datatables.net/v/dt/dt-3.1.6/datatables.min.css">
<script src="https://cdn.datatables.net/v/dt/dt-3.1.6/datatables.min.js"></script>

    @vite(["resources/css/index.css", "resources/css/admin/layout.css"])
    @yield('styles')
</head>

<body class="admin-body">

    <div class="d-lg-flex">

        <!-- ================= Sidebar (offcanvas on mobile) ================= -->
        @include("admin.sidebar")

        <!-- ================= Main ================= -->
        <div class="admin-main flex-grow-1">

            <!-- Top bar -->
            @include("admin.header")


            <div class="toast-container position-fixed top-0 end-0 p-3">

                <div id="toast"
                    class="toast align-items-center border-0"
                    role="alert"
                    aria-live="assertive"
                    aria-atomic="true">

                    <div class="d-flex">

                        <div class="toast-body" id="toastMessage">
                            Notification message
                        </div>

                        <button type="button"
                            class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast"
                            aria-label="Close">
                        </button>

                    </div>

                </div>
            </div>

            <!-- Page content -->
            <main class="p-3 p-lg-4">
                @yield('main-content')
            </main>

            <footer class="px-3 px-lg-4 pb-4 small text-secondary d-flex flex-wrap justify-content-between gap-2">
                <span>&copy; {{ date('Y') }} VoltKart. All rights reserved.</span>
                <span>Admin Panel v1.0</span>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function showToast(message, type = "success") {

            let toastElement = document.getElementById("toast");

            let toastMessage = document.getElementById("toastMessage");

            // Remove previous background classes
            toastElement.classList.remove(
                "text-bg-success",
                "text-bg-danger"
            );

            toastElement.classList.add(`text-bg-${type}`);

            // Set message
            toastMessage.innerText = message;

            // Show toast
            let toast = bootstrap.Toast.getOrCreateInstance(
                toastElement, {
                    delay: 3000,
                    autohide: true
                }
            );

            toast.show();
        }
    </script>

    @yield('script')
</body>

</html>