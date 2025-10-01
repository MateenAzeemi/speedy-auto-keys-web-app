<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Order Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table align="center" width="100%" cellpadding="0" cellspacing="0" style="padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); overflow: hidden;">
                    
                    <!-- Header -->
                    <tr style="background-color: #002a5c;">
                        <td align="center" style="padding: 25px;">
                            <img src="https://speedyautokeys.com/assets/images/PNG%20Logo%20Files/Transparent%20Logo.png" alt="Speedy Auto Keys" width="130" style="display:block;">
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 30px; color: #333333;">
                            <h2 style="margin-top: 0;">Hi {{ $customer->name }},</h2>

                            @if ($appointment)
                                <p>Your locksmith appointment has been successfully booked! Here are the details:</p>

                                <table width="100%" style="margin: 20px 0;">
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
                            @else
                                <p>Thank you for your order! You placed an order without booking an appointment.</p>
                            @endif

                            <h4 style="color: #002a5c; margin-top: 30px;">Product Details</h4>
                            <table width="100%" style="margin-bottom: 20px;">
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

                            <p>
                                @if ($appointment)
                                    One of our locksmiths will contact you shortly.
                                @endif
                                If you have any questions, feel free to reach out.
                            </p>

                            <!-- Refund & Policy Section -->
                            <div style="margin: 30px 0;">
                                <table width="100%" cellpadding="20" cellspacing="0" style="background-color: #f7f7f7; border-radius: 8px;">
                                    <tr>
                                        <td style="font-size: 14px; color: #555555; line-height: 1.6;">
                                            @if ($appointment)
                                                <h4><strong>Refund & Return Policy</strong></h4>
                                                <p>All products are eligible for a refund in the original unopened package only.</p>
                                                <p>If you are making an appointment, the locksmith will confirm you have the correct product. All products are eligible for return for exchange. If the locksmith determines the product is incorrect or defective, arrangements will be made for return and exchange. The locksmith may reschedule the appointment for this. Price differences will be automatically credited/debited to your original payment method.</p>
                                                <p>The $19 appointment deposit is non-refundable unless the locksmith cannot complete the job due to technical issues with their tools. Vehicle-related issues (e.g., low battery, computer problems) are not grounds for refunds and may incur an additional return visit fee.</p>
                                                <p>Once the job is completed successfully, Speedy Auto Keys' responsibilities are fulfilled. All refunds are processed through the original payment method.</p>
                                            @else
                                             <h4><strong>Refund & Return Policy</strong></h4>
                                                <p>All products are eligible for a refund in the original unopened package only.</p>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Support -->
                            <p style="color: #555555; font-size: 14px;">
                                For support, email us at 
                                <a href="mailto:customerservice@speedyautokeys.com" style="color: #002a5c; text-decoration: none;">
                                    customerservice@speedyautokeys.com
                                </a>.
                                <br><br>
                                Thank you,<br>
                                <strong>Speedy Auto Keys Team</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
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
