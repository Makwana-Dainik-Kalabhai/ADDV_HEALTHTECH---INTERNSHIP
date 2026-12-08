<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Confirmation</title>
</head>

<body style="margin:0; padding:0; background:#f4f6f9; font-family:Arial,sans-serif;">

    <div style="max-width:600px; margin:30px auto; background:#ffffff;
                border-radius:10px; overflow:hidden;">

        <div style="background:#2563eb; padding:25px; text-align:center; color:white;">
            <h2 style="margin:0;">Thank You for Contacting Us!</h2>
        </div>

        <div style="padding:30px; color:#333;">

            <h3>Hello {{ $contact['name'] }},</h3>

            <p style="line-height:1.7; color:#555;">
                Thank you for reaching out to us.
                We have successfully received your message.
                Our team will review your inquiry and get back
                to you as soon as possible.
            </p>

            <h3 style="color:#2563eb;">Your Submitted Details</h3>

            <div style="background:#f8fafc; padding:20px;
                        border-radius:8px; line-height:1.8;">

                <p><strong>Name:</strong> {{ $contact['name'] }}</p>

                <p><strong>Email:</strong> {{ $contact['email'] }}</p>

                <p><strong>Subject:</strong> {{ $contact['title'] }}</p>

                <p><strong>Message:</strong></p>

                <p style="white-space:pre-line;">
                    {{ $contact['message'] }}
                </p>

            </div>

            <p style="line-height:1.7; color:#555;">
                We appreciate your patience and look forward
                to assisting you.
            </p>

            <p>
                Best Regards,<br>
                <strong>Customer Support Team</strong><br>
                Your E-Commerce Company
            </p>

        </div>

        <div style="background:#f1f5f9; padding:18px;
                    text-align:center; color:#64748b; font-size:12px;">

            <p>Thank you for getting in touch with us!</p>

            <p>&copy; {{ date('Y') }} Your E-Commerce Company. All rights reserved.</p>

        </div>

    </div>

</body>

</html>