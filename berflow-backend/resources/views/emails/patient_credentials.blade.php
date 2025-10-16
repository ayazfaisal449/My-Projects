<!DOCTYPE html>
<html>

<head>
    <title>Patient Account Credentials</title>
</head>

<body>
    <h2>Welcome, {{ $name }}!</h2>

    <p>Your Patient account has been created successfully. Here are your login credentials:</p>

    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Password:</strong> {{ $password }}</p>

    <p>You can login using this link: <a href="{{ $loginUrl }}">{{ $loginUrl }}</a></p>

    <p>For security reasons, we recommend changing your password after first login.</p>

    <p>Best regards,<br>
        The Hospital Team</p>
</body>

</html>
