<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="VoltKart – shop the latest smartphones, laptops, headphones, smartwatches, cameras and gaming gear at unbeatable prices.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @yield("title")

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield("styles")
</head>


<body>

    <!-- 1. Announcement bar -->
    <div class="announcement">
        <div class="container">
            <i class="bi bi-truck"></i> <strong>Free shipping</strong> on orders over ₹999 &nbsp;|&nbsp;
            <i class="bi bi-lightning-charge-fill"></i> Flat <strong>25% OFF</strong> on selected electronics — use code <strong>VOLT25</strong>
        </div>
    </div>


    @include("user.header")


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

    @yield("main-content")

    @include("user.footer")

</body>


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

@yield("script")

</html>