<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub — Ticket Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { font-family: 'Segoe UI', sans-serif; }
        body {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .ticket-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
        }
        .ticket-header {
            background: linear-gradient(135deg, #1a1a2e, #e94560);
            padding: 30px;
            text-align: center;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            margin-top: 12px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .info-row:last-child { border: none; }
        .info-label { color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-value { font-weight: 700; color: #333; }
        .brand { font-size: 20px; font-weight: 900; color: #fff; text-decoration: none; }
        .brand b { color: #e94560; }
    </style>
</head>
<body>

<div class="ticket-card">

    {{-- Header --}}
    <div class="ticket-header">
        <div style="margin-bottom:15px;">
            <a href="{{ url('/') }}" class="brand">Event<b>Hub</b></a>
        </div>

        @if($booking->status == 'confirmed')
            <div style="font-size:50px;">✅</div>
            <h5 style="color:#fff;font-weight:800;margin-top:10px;margin-bottom:5px;">
                Valid Ticket!
            </h5>
            <span class="status-badge" style="background:rgba(34,197,94,0.2);color:#4ade80;border:1px solid rgba(34,197,94,0.4);">
                ✓ Confirmed
            </span>
        @elseif($booking->status == 'attended')
            <div style="font-size:50px;">⚠️</div>
            <h5 style="color:#fff;font-weight:800;margin-top:10px;margin-bottom:5px;">
                Already Used!
            </h5>
            <span class="status-badge" style="background:rgba(255,193,7,0.2);color:#ffd60a;border:1px solid rgba(255,193,7,0.4);">
                ⚠️ Already Attended
            </span>
        @else
            <div style="font-size:50px;">❌</div>
            <h5 style="color:#fff;font-weight:800;margin-top:10px;margin-bottom:5px;">
                Invalid Ticket!
            </h5>
            <span class="status-badge" style="background:rgba(220,53,69,0.2);color:#ff6b6b;border:1px solid rgba(220,53,69,0.4);">
                ✗ Cancelled
            </span>
        @endif
    </div>

    {{-- Event Info --}}
    <div class="p-4">
        <div style="background:#f8f9fa;border-radius:12px;padding:16px;margin-bottom:20px;text-align:center;">
            <div style="font-size:12px;color:#999;margin-bottom:5px;">Event</div>
            <div style="font-size:18px;font-weight:800;color:#1a1a2e;">{{ $booking->event->title }}</div>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">Attendee</div>
                <div class="info-value">{{ $booking->user->name }}</div>
            </div>
            <i class="bi bi-person-circle text-muted fs-4"></i>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">Booking Reference</div>
                <div class="info-value" style="color:#e94560;letter-spacing:1px;">
                    {{ $booking->booking_reference }}
                </div>
            </div>
            <i class="bi bi-qr-code text-muted fs-4"></i>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">Date & Time</div>
                <div class="info-value">
                    {{ \Carbon\Carbon::parse($booking->event->event_date)->format('d M Y') }}
                    at {{ \Carbon\Carbon::parse($booking->event->event_time)->format('h:i A') }}
                </div>
            </div>
            <i class="bi bi-calendar-fill text-muted fs-4"></i>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">Venue</div>
                <div class="info-value">{{ $booking->event->venue }}</div>
            </div>
            <i class="bi bi-geo-alt-fill text-muted fs-4"></i>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">Tickets</div>
                <div class="info-value">{{ $booking->tickets_count }} Ticket(s)</div>
            </div>
            <i class="bi bi-ticket-fill text-muted fs-4"></i>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">Amount</div>
                <div class="info-value" style="color:{{ $booking->total_amount == 0 ? '#22c55e' : '#e94560' }}">
                    @if($booking->total_amount == 0) FREE
                    @else Rs. {{ number_format($booking->total_amount, 0) }}
                    @endif
                </div>
            </div>
            <i class="bi bi-currency-dollar text-muted fs-4"></i>
        </div>

    </div>

    {{-- Footer --}}
    <div style="background:#1a1a2e;padding:15px;text-align:center;">
        <div style="font-size:12px;color:rgba(255,255,255,0.4);">
            Verified by EventHub • {{ now()->format('d M Y h:i A') }}
        </div>
    </div>

</div>

</body>
</html>