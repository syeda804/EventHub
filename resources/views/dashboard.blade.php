@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- Welcome Banner --}}
<div class="mb-4" style="background:linear-gradient(135deg,#1a1a2e,#16213e);
     border-radius:20px;padding:30px 35px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-30px;right:-30px;width:150px;height:150px;
                background:rgba(233,69,96,0.1);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-40px;right:100px;width:200px;height:200px;
                background:rgba(249,115,22,0.05);border-radius:50%;"></div>
    <div style="position:relative;z-index:2;">
        <div style="font-size:13px;color:rgba(255,255,255,0.4);
                    text-transform:uppercase;letter-spacing:2px;margin-bottom:8px;">
            Welcome Back 👋
        </div>
        <h3 style="color:#fff;font-weight:900;margin-bottom:5px;font-size:28px;">
            {{ auth()->user()->name }}
        </h3>
        <p style="color:rgba(255,255,255,0.45);margin:0;font-size:15px;">
            Here's what's happening on EventHub today.
        </p>
    </div>
</div>

{{-- Admin --}}
@if(auth()->user()->role === 'admin')
<div class="row g-4">
    <div class="col-md-4">
        <a href="{{ route('admin.dashboard') }}" style="text-decoration:none;">
            <div class="card border-0 shadow-sm h-100 p-4"
                 style="border-radius:20px;background:linear-gradient(135deg,#e94560,#f97316);
                        color:#fff;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'"
                 onmouseout="this.style.transform=''">
                <div style="font-size:40px;margin-bottom:15px;">🛡️</div>
                <h5 class="fw-bold mb-2">Admin Panel</h5>
                <p style="opacity:0.8;font-size:14px;margin:0;">
                    Manage events, users, and view analytics
                </p>
                <div style="margin-top:20px;font-size:13px;font-weight:700;">
                    Open Panel <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.events') }}" style="text-decoration:none;">
            <div class="card border-0 shadow-sm h-100 p-4"
                 style="border-radius:20px;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div style="width:55px;height:55px;background:rgba(13,110,253,0.1);
                            border-radius:16px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-calendar-event text-primary" style="font-size:24px;"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#333;">Manage Events</h5>
                <p class="text-muted mb-0" style="font-size:14px;">
                    Approve, reject and manage all events
                </p>
                <div style="margin-top:20px;font-size:13px;font-weight:700;color:#0d6efd;">
                    View Events <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.users') }}" style="text-decoration:none;">
            <div class="card border-0 shadow-sm h-100 p-4"
                 style="border-radius:20px;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div style="width:55px;height:55px;background:rgba(25,135,84,0.1);
                            border-radius:16px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-people text-success" style="font-size:24px;"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#333;">Manage Users</h5>
                <p class="text-muted mb-0" style="font-size:14px;">
                    View and update user roles
                </p>
                <div style="margin-top:20px;font-size:13px;font-weight:700;color:#198754;">
                    View Users <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </a>
    </div>
</div>
@endif

{{-- Organizer --}}
@if(auth()->user()->role === 'organizer')
<div class="row g-4">
    <div class="col-md-4">
        <a href="{{ route('events.create') }}" style="text-decoration:none;">
            <div class="card border-0 shadow-sm h-100 p-4"
                 style="border-radius:20px;background:linear-gradient(135deg,#e94560,#f97316);
                        color:#fff;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'"
                 onmouseout="this.style.transform=''">
                <div style="font-size:40px;margin-bottom:15px;">🎪</div>
                <h5 class="fw-bold mb-2">Create Event</h5>
                <p style="opacity:0.8;font-size:14px;margin:0;">
                    Start organizing your next amazing event
                </p>
                <div style="margin-top:20px;font-size:13px;font-weight:700;">
                    Create Now <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('events.index') }}" style="text-decoration:none;">
            <div class="card border-0 shadow-sm h-100 p-4"
                 style="border-radius:20px;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div style="width:55px;height:55px;background:rgba(13,110,253,0.1);
                            border-radius:16px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-calendar-event text-primary" style="font-size:24px;"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#333;">My Events</h5>
                <p class="text-muted mb-0" style="font-size:14px;">
                    View and manage all your events
                </p>
                <div style="margin-top:20px;font-size:13px;font-weight:700;color:#0d6efd;">
                    View Events <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('attendance.scan') }}" style="text-decoration:none;">
            <div class="card border-0 shadow-sm h-100 p-4"
                 style="border-radius:20px;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div style="width:55px;height:55px;background:rgba(25,135,84,0.1);
                            border-radius:16px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-qr-code-scan text-success" style="font-size:24px;"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#333;">Scan QR Code</h5>
                <p class="text-muted mb-0" style="font-size:14px;">
                    Scan attendee QR codes at entrance
                </p>
                <div style="margin-top:20px;font-size:13px;font-weight:700;color:#198754;">
                    Open Scanner <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </a>
    </div>
</div>
@endif

{{-- Attendee --}}
@if(auth()->user()->role === 'attendee')
<div class="row g-4">
    <div class="col-md-4">
        <a href="{{ route('events.browse') }}" style="text-decoration:none;">
            <div class="card border-0 shadow-sm h-100 p-4"
                 style="border-radius:20px;background:linear-gradient(135deg,#e94560,#f97316);
                        color:#fff;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)'"
                 onmouseout="this.style.transform=''">
                <div style="font-size:40px;margin-bottom:15px;">🔍</div>
                <h5 class="fw-bold mb-2">Browse Events</h5>
                <p style="opacity:0.8;font-size:14px;margin:0;">
                    Discover amazing events near you
                </p>
                <div style="margin-top:20px;font-size:13px;font-weight:700;">
                    Explore Now <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('booking.index') }}" style="text-decoration:none;">
            <div class="card border-0 shadow-sm h-100 p-4"
                 style="border-radius:20px;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.1)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div style="width:55px;height:55px;background:rgba(13,110,253,0.1);
                            border-radius:16px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-ticket-perforated text-primary" style="font-size:24px;"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color:#333;">My Bookings</h5>
                <p class="text-muted mb-0" style="font-size:14px;">
                    View all your booked tickets
                </p>
                <div style="margin-top:20px;font-size:13px;font-weight:700;color:#0d6efd;">
                    View Tickets <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 p-4"
             style="border-radius:20px;transition:all 0.3s;cursor:pointer;"
             onclick="toggleChat()"
             onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.1)'"
             onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div style="width:55px;height:55px;background:rgba(255,193,7,0.1);
                        border-radius:16px;display:flex;align-items:center;
                        justify-content:center;margin-bottom:15px;">
                <i class="bi bi-stars text-warning" style="font-size:24px;"></i>
            </div>
            <h5 class="fw-bold mb-2" style="color:#333;">Ask AI</h5>
            <p class="text-muted mb-0" style="font-size:14px;">
                Get help from our AI assistant
            </p>
            <div style="margin-top:20px;font-size:13px;font-weight:700;color:#ffc107;">
                Chat Now <i class="bi bi-arrow-right ms-1"></i>
            </div>
        </div>
    </div>
</div>
{{-- Upcoming Events --}}
@if(auth()->user()->role === 'attendee')
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">🔥 Upcoming Events</h5>
            <a href="{{ route('events.browse') }}"
               style="color:#e94560;text-decoration:none;font-size:14px;font-weight:600;">
                View All <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    @forelse($upcomingEvents as $event)
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            @if($event->banner_image)
                <img src="{{ asset('storage/' . $event->banner_image) }}"
                     style="width:100%;height:160px;object-fit:cover;">
            @else
                <div style="width:100%;height:160px;
                            background:linear-gradient(135deg,#1a1a2e,#e94560);
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-calendar-event" style="font-size:40px;color:rgba(255,255,255,0.3);"></i>
                </div>
            @endif
            <div class="card-body p-3">
                <span style="background:rgba(233,69,96,0.1);color:#e94560;
                             padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                    {{ $event->category }}
                </span>
                <h6 class="fw-bold mt-2 mb-2" style="font-size:15px;">{{ $event->title }}</h6>
                <div style="font-size:12px;color:#888;margin-bottom:5px;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $event->venue }}
                </div>
                <div style="font-size:12px;color:#888;margin-bottom:12px;">
                    <i class="bi bi-calendar-fill text-primary me-1"></i>
                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    @if($event->ticket_price == 0)
                        <span style="color:#22c55e;font-weight:800;font-size:16px;">FREE</span>
                    @else
                        <span style="color:#e94560;font-weight:800;font-size:16px;">
                            Rs. {{ number_format($event->ticket_price, 0) }}
                        </span>
                    @endif
                    <a href="{{ route('events.detail', $event) }}"
                       style="background:linear-gradient(135deg,#e94560,#f97316);
                              color:#fff;padding:7px 16px;border-radius:20px;
                              font-size:12px;font-weight:700;text-decoration:none;">
                        Book Now
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
        <div class="col-12">
            <div class="text-center py-3 text-muted">No upcoming events right now</div>
        </div>
    @endforelse
</div>
@endif
@endif

@endsection