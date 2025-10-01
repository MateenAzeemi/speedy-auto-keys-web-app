<!DOCTYPE html>
<html>

<head>
    <title>Locksmith Account Approved</title>
</head>

<body>
    <h2>Hello {{ $name }},</h2>
    <p>We are pleased to inform you that your locksmith account has been approved.</p>
    <p>You can now log in using your registered email: <strong>{{ $email }}</strong>.</p>
    <p>Click the link below to access your account:</p>
    <p><a href="{{ url('https://speedyautokeys.com/locksmith/login') }}" style="background-color: #007bff; color: white; padding: 10px 15px; text-decoration: none; display: inline-block;">Login Now</a></p>
    <p>Best regards,</p>
    <p><strong>Speedy Auto Keys Team</strong></p>
</body>

</html>