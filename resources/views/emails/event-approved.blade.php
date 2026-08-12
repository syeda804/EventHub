<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0; }
        .container { max-width:600px; margin:30px auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
        .header { background:linear-gradient(135deg,#198754,#20c997); padding:30px; text-align:center; color:#fff; }
        .body { padding:30px; }
        .info-row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #eee; }
        .label { color:#666; font-size:14px; }
        .value { font-weight:bold; color:#333; }
        .footer { background:#1a1a2e; color:#fff; text-align:center; padding:20px; font-size:13px; }
        .btn { display:inline-block; background:#198754; color:#fff; padding:12px 30px; border-radius:8px; text-decoration:none; margin:10px 0; }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <div style="font-size:40px;">✅</div>
        <h1>Event Approved!</h1>
        <p style="margin:5px 0; opacity:0.9;">Your event is now live on EventHub</p>
    </div>

    <div class="body">
        <p>Hi <strong>{{ $event->organizer->name }}</strong>,</p>
        <p>Great news! Your event has been approved by our admin team and is now live!</p>

        <div class="info-row">
            <span class="label">🎪 Event Title</span>
            <span class="value">{{ $event->title }}</span>
        </div>
        <div class="info-row">
            <span class="label">📅 Event Date</span>
            <span class="value">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</span>
        </div>
        <div class="info-row">
            <span class="label">📍 Venue</span>
            <span class="value">{{ $event->venue }}</span>
        </div>
        <div class="info-row">
            <span class="label">🏷️ Category</span>
            <span class="value">{{ $event->category }}</span>
        </div>
        <div class="info-row">
            <span class="label">🎟️ Capacity</span>
            <span class="value">{{ $event->capacity }} seats</span>
        </div>

        <div style="text-align:center; margin-top:25px;">
            <a href="{{ url('/events') }}" class="btn">
                Manage My Events
            </a>
        </div>

        <p style="color:#666; font-size:13px; margin-top:20px;">
            Attendees can now browse and book tickets for your event. Good luck!
        </p>
    </div>

    <div class="footer">
        <p style="margin:0;">© {{ date('Y') }} EventHub. All rights reserved.</p>
    </div>

</div>
</body>
</html>