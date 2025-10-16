<!DOCTYPE html>
<html>

<head>
    <title>Pharmacy Account Credentials</title>
</head>

<body>
    <h1>Welcome to Berflow!</h1>
    <p>Your pharmacy account has been created successfully.</p>

    <p><strong>Pharmacy Name:</strong> {{ $pharmacy_name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Temporary Password:</strong> {{ $password }}</p>

    <p>You can login using this link: <a href="{{ $login_url }}">{{ $login_url }}</a></p>

    <p>Please change your password after first login for security reasons.</p>

    <p>Best regards,<br>
        The Hospital Team</p>
</body>

</html>
