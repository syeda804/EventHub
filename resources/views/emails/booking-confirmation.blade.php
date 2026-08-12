<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0; }
        .container { max-width:600px; margin:30px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
        .header { background:linear-gradient(135deg,#1a1a2e,#e94560); padding:30px; text-align:center; color:#fff; }
        .header h1 { margin:0; font-size:24px; }
        .body { padding:30px; }
        .info-row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #eee; }
        .label { color:#666; font-size:14px; }
        .value { font-weight:bold; color:#333; }
        .qr-section { text-align:center; padding:20px; background:#f8f9fa; border-radius:8px; margin:20px 0; }
        .reference { font-size:22px; font-weight:bold; color:#e94560; letter-spacing:2px; }
        .footer { background:#1a1a2e; color:#fff; text-align:center; padding:20px; font-size:13px; }
        .btn { display:inline-block; background:#e94560; color:#fff; padding:12px 30px; border-radius:8px; text-decoration:none; margin:10px 0; }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <div style="font-size:40px;">🎫</div>
        <h1>Booking Confirmed!</h1>
        <p style="margin:5px 0; opacity:0.9;">Your ticket has been booked successfully</p>
    </div>

    <div class="body">
        <p>Hi <strong>{{ $booking->user->name }}</strong>,</p>
        <p>Your booking for <strong>{{ $booking->event->title }}</strong> has been confirmed!</p>

        <div class="qr-section">
            <p style="color:#666; margin:0 0 10px;">Your Booking Reference</p>
            <div class="reference">{{ $booking->booking_reference }}</div>
            <p style="color:#666; font-size:13px; margin:10px 0 0;">Show this at the event entrance</p>
        </div>

        <div class="info-row">
            <span class="label">📅 Event Date</span>
            <span class="value">{{ \Carbon\Carbon::parse($booking->event->event_date)->format('d M Y') }}</span>
        </div>
        <div class="info-row">
            <span class="label">⏰ Event Time</span>
            <span class="value">{{ \Carbon\Carbon::parse($booking->event->event_time)->format('h:i A') }}</span>
        </div>
        <div class="info-row">
            <span class="label">📍 Venue</span>
            <span class="value">{{ $booking->event->venue }}</span>
        </div>
        <div class="info-row">
            <span class="label">🎟️ Tickets</span>
            <span class="value">{{ $booking->tickets_count }}</span>
        </div>
        <div class="info-row">
            <span class="label">💰 Amount Paid</span>
            <span class="value">
                {{ $booking->total_amount == 0 ? 'FREE' : 'Rs. ' . number_format($booking->total_amount, 0) }}
            </span>
        </div>

        <div style="text-align:center; margin-top:25px;">
            <a href="{{ url('/ticket/' . $booking->id) }}" class="btn">
                View My Ticket
            </a>
        </div>

        <p style="color:#666; font-size:13px; margin-top:20px;">
            If you have any questions, feel free to contact us. We look forward to seeing you at the event!
        </p>
    </div>

    <div class="footer">
        <p style="margin:0;">© {{ date('Y') }} EventHub. All rights reserved.</p>
    </div>

</div>
</body>
</html>