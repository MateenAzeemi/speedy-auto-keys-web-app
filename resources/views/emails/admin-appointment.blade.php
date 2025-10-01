<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Order Notification</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table align="center" width="100%" cellpadding="0" cellspacing="0" style="padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                    <tr style="background-color: #002a5c;">
                        <td align="center" style="padding: 20px;">
                            <img src="https://speedyautokeys.com/assets/images/PNG%20Logo%20Files/Transparent%20Logo.png" alt="Logo" width="130" style="display:block;">
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px;">
                            <h2 style="color: #333333;">New Order Received</h2>
                            <p style="color: #555555; font-size: 16px;">
                                A new order has been placed. Below are the details:
                            </p>

                            @if ($appointment)
                                <h4 style="color: #002a5c; margin-top: 20px;">Customer Details</h4>
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Name:</strong></td>
                                        <td style="padding: 6px 0;">{{ $appointment->customer->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Email:</strong></td>
                                        <td style="padding: 6px 0;">{{ $appointment->customer->email ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Primary Phone Number:</strong></td>
                                        <td style="padding: 6px 0;">{{ $appointment->customer->phone_number ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Secondary Phone Number:</strong></td>
                                        <td style="padding: 6px 0;">{{ $appointment->customer->secondary_phone_number ?? 'N/A' }}</td>
                                    </tr>
                                </table>
                            @else
                                <p style="color: #888;">This order was placed without an appointment.</p>
                            @endif

                            @if ($locksmith)
                                <h4 style="color: #002a5c; margin-top: 20px;">Locksmith Details</h4>
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Name:</strong></td>
                                        <td style="padding: 6px 0;">{{ $locksmith->contact_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Email:</strong></td>
                                        <td style="padding: 6px 0;">{{ $locksmith->notification_email ?? ($locksmith->user->email ?? 'N/A') }}</td>
                                    </tr>
                                </table>
                            @endif

                            @if ($appointment)
                                <h4 style="color: #002a5c; margin-top: 20px;">Appointment Details</h4>
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Date:</strong></td>
                                        <td style="padding: 6px 0;">{{ $appointment->appointment_date }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Time:</strong></td>
                                        <td style="padding: 6px 0;">{{ $appointment->appointment_time }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Location:</strong></td>
                                        <td style="padding: 6px 0;">{{ $appointment->location }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0;"><strong>Notes:</strong></td>
                                        <td style="padding: 6px 0;">{{ $appointment->notes ?? 'N/A' }}</td>
                                    </tr>
                                </table>
                            @endif

                            <h4 style="color: #002a5c; margin-top: 20px;">Product Details</h4>
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding: 6px 0;"><strong>Name:</strong></td>
                                    <td style="padding: 6px 0;">{{ $product->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0;"><strong>Make:</strong></td>
                                    <td style="padding: 6px 0;">{{ $product->vehicle_make ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0;"><strong>Model:</strong></td>
                                    <td style="padding: 6px 0;">{{ $product->vehicle_model ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0;"><strong>Year:</strong></td>
                                    <td style="padding: 6px 0;">{{ $product->vehicle_year ?? 'N/A' }}</td>
                                </tr>
                            </table>

                            <p style="margin-top: 30px; color: #555555;">This is an automated notification for internal use.</p>
                        </td>
                    </tr>
                    <tr style="background-color: #f0f0f0;">
                        <td align="center" style="padding: 15px; font-size: 12px; color: #888888;">
                            &copy; {{ date('Y') }} Speedy Auto Keys. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
