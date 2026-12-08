<!DOCTYPE html>
<html>

<head>
    <title>Welcome Email</title>
</head>

<body>

    <h2>Welcome, {{ $user->first_name }} {{ $user->last_name }}!</h2>

    <p>
        Thank you for registering with our
        e-commerce website.
    </p>

    <p>
        Your account has been successfully created.
    </p>

    <h4>Happy Shopping!</h4>

    <p>Regards,<br>Our E-Commerce Team</p>

</body>

</html>