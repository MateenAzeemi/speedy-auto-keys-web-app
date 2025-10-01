<!DOCTYPE html>
<html>

<head>
    <title>Parts Verification Request | Speedy-Auto-Keys</title>
</head>

<body>
    <h2>New Parts Verification Request</h2>

    <p><strong>User Name:</strong> {{ $verification->name }}</p>
    <p><strong>Vehicle Make:</strong> {{ $verification->make }}</p>
    <p><strong>Vehicle Model:</strong> {{ $verification->model }}</p>
    <p><strong>Vehicle Year:</strong> {{ $verification->year }}</p>
    <p><strong>VIN:</strong> {{ $verification->vin }}</p>

    <p>Submitted on: {{ $verification->created_at->format('m/d/Y H:i') }}</p>
</body>

</html>
