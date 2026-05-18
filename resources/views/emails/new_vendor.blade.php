<!DOCTYPE html>
<html>
<head>
    <title>Vendor Status Update</title>
</head>
<body style="font-family: Arial, sans-serif;">

    <h2>Hello {{ $vendor->name }},</h2>

    @if($status == 'approved')
        <p style="color: green;">
            🎉 Congratulations! Your vendor account has been <strong>APPROVED</strong>.
        </p>

        <p>You can now login and start managing your products.</p>

        <a href="{{ url('/vendor/login') }}"
           style="padding:10px 15px; background:#4f46e5; color:white; text-decoration:none;">
            Login Now
        </a>

    @else
        <p style="color: red;">
            ❌ Unfortunately, your vendor account has been <strong>REJECTED</strong>.
        </p>

        <p>
            If you believe this is a mistake, please contact our support team.
        </p>
    @endif

    <br><br>
    <p>Regards,<br><strong>ACTT Connect Team</strong></p>

</body>
</html>
