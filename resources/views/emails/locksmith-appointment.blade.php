<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Appointment Booked</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table align="center" width="100%" cellpadding="0" cellspacing="0" style="padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                    <tr style="background-color: #002a5c;">
                        <td align="center" style="padding: 20px;">
                            <img src="https://speedyautokeys.com/assets/images/PNG%20Logo%20Files/Transparent%20Logo.png" alt="Logo" width="130" height="auto" style="display:block;">
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px;">
                            <h2 style="color: #333333;">Hi {{ $locksmith->contact_name }},</h2>
                            <p style="color: #555555; font-size: 16px;">
                                A new locksmith appointment has been assigned to you. Please find the details below:
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 20px;">
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Date:</strong></td>
                                    <td style="padding: 8px 0;">{{ $appointment->appointment_date }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Time:</strong></td>
                                    <td style="padding: 8px 0;">{{ $appointment->appointment_time }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Location:</strong></td>
                                    <td style="padding: 8px 0;">{{ $appointment->location }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;"><strong>Notes:</strong></td>
                                    <td style="padding: 8px 0;">{{ $appointment->notes ?? 'N/A' }}</td>
                                </tr>
                            </table>

                            @php
                                $customer = \App\Models\User::find($appointment->customer_id);
                            @endphp

                            @if($customer)
                            <h4 style="margin-top: 30px; color: #333;">Customer Contact Information</h4>
                            <p style="color: #555;">
                                <strong>Name:</strong> {{ $customer->name }}<br>
                                <strong>Email:</strong> {{ $customer->email }}<br>
                                @if($customer->phone_number)
                                    <strong>Primary Phone Number:</strong> {{ $customer->phone_number }}
                                @endif
                                  @if($customer->secondary_phone_number)
                                    <strong>Secondary Phone Number:</strong> {{ $customer->secondary_phone_number }}
                                @endif
                            </p>
                            @endif

                             @if($product)
                            <h4 style="margin-top: 30px; color: #333;">Product Information</h4>
                            <p style="color: #555;">
                                <strong>Name:</strong> {{ $product->name }}<br>
                                <strong>Make:</strong> {{ $product->vehicle_make }}<br>
                              
                                    <strong>Model:</strong> {{ $product->vehicle_model }}
                             
                                 
                                    <strong>Year:</strong> {{ $product->vehicle_year }}
                               
                            </p>
                            @endif

                            <p style="margin-top: 30px; color: #555555;">
                                For any questions or support, please contact us at <a href="mailto:customerservice@speedyautokeys.com" style="color: #002a5c; text-decoration: none;">customerservice@speedyautokeys.com</a>.<br><br>
                                Thank you,<br><strong>Speedy Auto Keys Team</strong>
                            </p>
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