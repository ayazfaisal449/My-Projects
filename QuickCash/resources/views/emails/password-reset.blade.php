<!DOCTYPE html>
<html>

<head>
    <title>Password Reset Code</title>
</head>

<body>
    <h2>Password Reset Request</h2>
    <p>Hello {{ $user->first_name }},</p>
    <p>Your password reset code is:</p>
    <h3>{{ $code }}</h3>
    <p>This code will expire in 15 minutes.</p>
    <p>If you didn't request this, please ignore this email.</p>
</body>

</html>
