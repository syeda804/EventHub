@extends('layouts.app')
@section('title', 'My Bookings')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">My Bookings</h4>
        <p class="text-muted mb-0">All your booked events</p>
    </div>
    <a href="{{ route('events.browse') }}"
       style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;
              padding:10px 25px;border-radius:50px;text-decoration:none;
              font-size:14px;font-weight:600;">
        <i class="bi bi-search me-2"></i>Browse Events
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

@if($bookings->count() > 0)

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
                <div class="fs-3 fw-bold text-primary">{{ $bookings->count() }}</div>
                <div class="text-muted small">Total Bookings</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
                <div class="fs-3 fw-bold text-success">
                    {{ $bookings->where('status','confirmed')->count() }}
                </div>
                <div class="text-muted small">Confirmed</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
                <div class="fs-3 fw-bold text-info">
                    {{ $bookings->where('status','attended')->count() }}
                </div>
                <div class="text-muted small">Attended</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
                <div class="fs-3 fw-bold text-danger">
                    Rs. {{ number_format($bookings->where('status','!=','cancelled')->sum('total_amount'), 0) }}
                </div>
                <div class="text-muted small">Total Spent</div>
            </div>
        </div>
    </div>

    {{-- Bookings List --}}
    <div class="row g-4">
        @foreach($bookings as $booking)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100"
                 style="border-radius:20px;overflow:hidden;transition:all 0.3s;"
                 onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.12)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">

                {{-- Card Top --}}
                <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:20px 25px;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div style="font-size:12px;color:rgba(255,255,255,0.4);
                                        text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">
                                Booking Reference
                            </div>
                            <div style="font-size:18px;font-weight:800;color:#e94560;
                                        letter-spacing:2px;">
                                {{ $booking->booking_reference }}
                            </div>
                        </div>
                        @if($booking->status == 'confirmed')
                            <span style="background:rgba(34,197,94,0.2);border:1px solid rgba(34,197,94,0.4);
                                         color:#22c55e;padding:5px 14px;border-radius:20px;
                                         font-size:12px;font-weight:700;">
                                ✓ Confirmed
                            </span>
                        @elseif($booking->status == 'attended')
                            <span style="background:rgba(13,110,253,0.2);border:1px solid rgba(13,110,253,0.4);
                                         color:#60a5fa;padding:5px 14px;border-radius:20px;
                                         font-size:12px;font-weight:700;">
                                ✓ Attended
                            </span>
                        @else
                            <span style="background:rgba(220,53,69,0.2);border:1px solid rgba(220,53,69,0.4);
                                         color:#f87171;padding:5px 14px;border-radius:20px;
                                         font-size:12px;font-weight:700;">
                                ✗ Cancelled
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="font-size:17px;">
                        {{ $booking->event->title }}
                    </h5>

                    <div class="d-flex flex-column gap-2 mb-4">
                        <div style="font-size:13px;color:#666;">
                            <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                            {{ $booking->event->venue }}
                        </div>
                        <div style="font-size:13px;color:#666;">
                            <i class="bi bi-calendar-fill text-primary me-2"></i>
                            {{ \Carbon\Carbon::parse($booking->event->event_date)->format('d M Y') }}
                            at {{ \Carbon\Carbon::parse($booking->event->event_time)->format('h:i A') }}
                        </div>
                        <div style="font-size:13px;color:#666;">
                            <i class="bi bi-ticket-fill text-warning me-2"></i>
                            {{ $booking->tickets_count }} Ticket(s)
                        </div>
                        <div style="font-size:13px;color:#666;">
                            <i class="bi bi-currency-dollar text-success me-2"></i>
                            @if($booking->total_amount == 0)
                                <span style="color:#22c55e;font-weight:700;">FREE</span>
                            @else
                                <span class="fw-semibold">
                                    Rs. {{ number_format($booking->total_amount, 0) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex gap-2">
                        @if($booking->status !== 'cancelled')
                            <a href="{{ route('ticket.show', $booking) }}"
                               style="flex:1;background:linear-gradient(135deg,#e94560,#f97316);
                                      color:#fff;padding:11px;border-radius:10px;
                                      font-size:13px;font-weight:700;text-align:center;
                                      text-decoration:none;display:block;">
                                <i class="bi bi-qr-code me-1"></i> View Ticket
                            </a>
                        @endif

                        @if($booking->status == 'confirmed')
                            <form action="{{ route('booking.cancel', $booking) }}"
                                  method="POST"
                                  onsubmit="return confirm('Cancel this booking?')">
                                @csrf
                                <button style="background:#fff;color:#e94560;
                                               border:2px solid #e94560;padding:11px 16px;
                                               border-radius:10px;font-size:13px;
                                               font-weight:700;cursor:pointer;
                                               transition:all 0.3s;"
                                        onmouseover="this.style.background='#e94560';this.style.color='#fff'"
                                        onmouseout="this.style.background='#fff';this.style.color='#e94560'">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>

@else
    <div class="text-center py-5">
        <div style="width:100px;height:100px;
                    background:linear-gradient(135deg,rgba(233,69,96,0.1),rgba(249,115,22,0.1));
                    border-radius:25px;display:flex;align-items:center;justify-content:center;
                    margin:0 auto 20px;">
            <i class="bi bi-ticket-perforated" style="font-size:45px;color:#e94560;"></i>
        </div>
        <h5 class="fw-bold">No bookings yet!</h5>
        <p class="text-muted">Start exploring events and book your first ticket</p>
        <a href="{{ route('events.browse') }}"
           style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;
                  padding:12px 35px;border-radius:50px;text-decoration:none;
                  font-weight:600;display:inline-block;margin-top:10px;">
            Browse Events
        </a>
    </div>
@endif

@endsection