<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #3b82f6;
            margin: 0;
            font-size: 28px;
        }
        .booking-details {
            background-color: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .property-info {
            background-color: #eff6ff;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #3b82f6;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #374151;
        }
        .value {
            color: #6b7280;
        }
        .total {
            background-color: #3b82f6;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .cta-button {
            display: inline-block;
            background-color: #3b82f6;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Booking Confirmed!</h1>
            <p>Your property booking has been successfully confirmed</p>
        </div>

        <div class="property-info">
            <h2>{{ $property->title }}</h2>
            <p><strong>Location:</strong> {{ $property->location }}</p>
            <p><strong>Description:</strong> {{ $property->description }}</p>
        </div>

        <div class="booking-details">
            <h3>📅 Booking Details</h3>
            <div class="info-row">
                <span class="label">Booking ID:</span>
                <span class="value">#{{ $booking->id }}</span>
            </div>
            <div class="info-row">
                <span class="label">Check-in Date:</span>
                <span class="value">{{ $booking->start_date->format('F j, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="label">Check-out Date:</span>
                <span class="value">{{ $booking->end_date->format('F j, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="label">Number of Nights:</span>
                <span class="value">{{ $booking->total_nights }}</span>
            </div>
            <div class="info-row">
                <span class="label">Price per Night:</span>
                <span class="value">${{ number_format($property->price_per_night, 2) }}</span>
            </div>
        </div>

        <div class="total">
            Total Amount: ${{ number_format($booking->total_price, 2) }}
        </div>

        <div class="booking-details">
            <h3>👤 Guest Information</h3>
            <div class="info-row">
                <span class="label">Name:</span>
                <span class="value">{{ $user->name }}</span>
            </div>
            <div class="info-row">
                <span class="label">Email:</span>
                <span class="value">{{ $user->email }}</span>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/bookings') }}" class="cta-button">View My Bookings</a>
        </div>

        <div class="footer">
            <p>Thank you for choosing Anser Property Booking!</p>
            <p>If you have any questions, please contact our support team.</p>
            <p><small>This is an automated email. Please do not reply directly to this message.</small></p>
        </div>
    </div>
</body>
</html>
