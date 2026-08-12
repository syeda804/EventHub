@extends('layouts.app')
@section('title', 'Event Detail')

@section('content')

<div class="row g-4">

    {{-- Left: Event Info --}}
    <div class="col-lg-8">

        {{-- Back Button --}}
        <div class="mb-4">
            <a href="{{ route('events.browse') }}"
               style="color:#666;text-decoration:none;font-size:14px;font-weight:600;">
                <i class="bi bi-arrow-left me-2"></i>Back to Events
            </a>
        </div>

        {{-- Banner --}}
        <div style="border-radius:20px;overflow:hidden;margin-bottom:30px;position:relative;">
            @if($event->banner_image)
                <img src="{{ asset('storage/' . $event->banner_image) }}"
                     style="width:100%;height:380px;object-fit:cover;" alt="{{ $event->title }}">
            @else
                <div style="width:100%;height:380px;
                            background:linear-gradient(135deg,#1a1a2e,#e94560);
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-calendar-event" style="font-size:80px;color:rgba(255,255,255,0.2);"></i>
                </div>
            @endif

            {{-- Status Badge --}}
            <div style="position:absolute;top:20px;right:20px;">
                @if($event->status == 'approved')
                    <span style="background:rgba(34,197,94,0.9);backdrop-filter:blur(10px);
                                 color:#fff;padding:8px 18px;border-radius:20px;
                                 font-size:13px;font-weight:700;">
                        <i class="bi bi-check-circle me-1"></i>Live
                    </span>
                @endif
            </div>
        </div>

        {{-- Title & Category --}}
        <div class="mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span style="background:linear-gradient(135deg,rgba(233,69,96,0.1),rgba(249,115,22,0.1));
                             border:1px solid rgba(233,69,96,0.2);color:#e94560;
                             padding:5px 16px;border-radius:20px;font-size:12px;font-weight:700;
                             text-transform:uppercase;letter-spacing:1px;">
                    {{ $event->category }}
                </span>
                <span style="background:#f8f9fa;color:#666;padding:5px 16px;
                             border-radius:20px;font-size:12px;font-weight:600;">
                    {{ ucfirst($event->ticket_type) }} Ticket
                </span>
            </div>
            <h2 class="fw-bold" style="font-size:32px;line-height:1.2;">{{ $event->title }}</h2>
        </div>

        {{-- Event Details Grid --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#999;text-transform:uppercase;
                                                 letter-spacing:1px;font-size:12px;">
                    Event Details
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:45px;height:45px;background:rgba(233,69,96,0.1);
                                        border-radius:12px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-geo-alt-fill text-danger fs-5"></i>
                            </div>
                            <div>
                                <div style="font-size:12px;color:#999;">Venue</div>
                                <div class="fw-semibold">{{ $event->venue }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:45px;height:45px;background:rgba(13,110,253,0.1);
                                        border-radius:12px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-calendar-fill text-primary fs-5"></i>
                            </div>
                            <div>
                                <div style="font-size:12px;color:#999;">Date</div>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:45px;height:45px;background:rgba(255,193,7,0.1);
                                        border-radius:12px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-clock-fill text-warning fs-5"></i>
                            </div>
                            <div>
                                <div style="font-size:12px;color:#999;">Time</div>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:45px;height:45px;background:rgba(25,135,84,0.1);
                                        border-radius:12px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-people-fill text-success fs-5"></i>
                            </div>
                            <div>
                                <div style="font-size:12px;color:#999;">Capacity</div>
                                <div class="fw-semibold">
                                    {{ $event->booked_seats }}/{{ $event->capacity }} booked
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Description --}}
        <div class="card border-0 shadow-sm" style="border-radius:16px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color:#999;text-transform:uppercase;
                                                 letter-spacing:1px;font-size:12px;">
                    About This Event
                </h6>
                <p style="color:#555;line-height:1.9;font-size:15px;margin:0;">
                    {{ $event->description }}
                </p>
            </div>
        </div>

    </div>

    {{-- Right: Booking Card --}}
    <div class="col-lg-4">
        <div style="position:sticky;top:90px;">

            {{-- Price Card --}}
            <div class="card border-0 shadow" style="border-radius:20px;overflow:hidden;">

                {{-- Card Header --}}
                <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:25px;">
                    <div style="font-size:13px;color:rgba(255,255,255,0.5);margin-bottom:5px;">
                        Ticket Price
                    </div>
                    @if($event->ticket_price == 0)
                        <div style="font-size:40px;font-weight:900;color:#22c55e;">FREE</div>
                    @else
                        <div style="font-size:40px;font-weight:900;
                                    background:linear-gradient(135deg,#e94560,#f97316);
                                    -webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                            Rs. {{ number_format($event->ticket_price, 0) }}
                        </div>
                    @endif
                    <div style="font-size:13px;color:rgba(255,255,255,0.4);margin-top:5px;">
                        per ticket
                    </div>
                </div>

                <div class="p-4">

                    {{-- Seats Progress --}}
                    <div class="mb-4">
                        @php $percent = ($event->booked_seats / $event->capacity) * 100; @endphp
                        <div class="d-flex justify-content-between mb-2">
                            <span style="font-size:13px;color:#666;">Seats Available</span>
                            <span style="font-size:13px;font-weight:700;color:#e94560;">
                                {{ $event->capacity - $event->booked_seats }} left
                            </span>
                        </div>
                        <div style="background:#f0f0f0;border-radius:10px;height:8px;overflow:hidden;">
                            <div style="width:{{ $percent }}%;height:100%;
                                        background:linear-gradient(135deg,#e94560,#f97316);
                                        border-radius:10px;"></div>
                        </div>
                    </div>

                    @if($alreadyBooked)
                        <div style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);
                                    border-radius:12px;padding:15px;text-align:center;margin-bottom:15px;">
                            <i class="bi bi-check-circle-fill text-success fs-4"></i>
                            <div class="fw-bold mt-2">Already Booked!</div>
                            <div style="font-size:13px;color:#666;margin-top:5px;">
                                You have a ticket for this event
                            </div>
                        </div>
                        <a href="{{ route('booking.index') }}"
                           style="background:#f8f9fa;color:#333;border:2px solid #eee;
                                  padding:14px;border-radius:12px;font-size:14px;font-weight:700;
                                  width:100%;display:block;text-align:center;text-decoration:none;">
                            <i class="bi bi-ticket me-2"></i>View My Tickets
                        </a>

                    @elseif($event->isFullyBooked())
                        <div style="background:rgba(220,53,69,0.1);border:1px solid rgba(220,53,69,0.3);
                                    border-radius:12px;padding:15px;text-align:center;">
                            <i class="bi bi-x-circle-fill text-danger fs-4"></i>
                            <div class="fw-bold mt-2 text-danger">Sold Out!</div>
                            <div style="font-size:13px;color:#666;margin-top:5px;">
                                This event is fully booked
                            </div>
                        </div>

                    @else
                        <a href="{{ route('payment.checkout', $event) }}"
                           style="background:linear-gradient(135deg,#e94560,#f97316);
                                  color:#fff;border:none;padding:16px;border-radius:12px;
                                  font-size:15px;font-weight:700;width:100%;
                                  display:block;text-align:center;text-decoration:none;
                                  transition:all 0.3s;box-shadow:0 8px 25px rgba(233,69,96,0.3);">
                            @if($event->ticket_price == 0)
                                <i class="bi bi-ticket me-2"></i>Book Free Ticket
                            @else
                                <i class="bi bi-credit-card me-2"></i>Buy Ticket Now
                            @endif
                        </a>
                    @endif

                    {{-- Event Summary --}}
                    <div style="border-top:1px solid #f0f0f0;margin-top:20px;padding-top:20px;">
                        <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                            <span style="color:#666;">Date</span>
                            <span class="fw-semibold">
                                {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                            <span style="color:#666;">Time</span>
                            <span class="fw-semibold">
                                {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between" style="font-size:13px;">
                            <span style="color:#666;">Type</span>
                            <span class="fw-semibold">{{ ucfirst($event->ticket_type) }}</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection