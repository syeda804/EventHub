@extends('layouts.app')
@section('title', 'Event Details')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('events.index') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;transition:all 0.3s;"
       onmouseover="this.style.borderColor='#e94560';this.style.color='#e94560'"
       onmouseout="this.style.borderColor='#eee';this.style.color='#333'">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Event Details</h4>
        <p class="text-muted mb-0 small">View your event information</p>
    </div>
</div>

<div class="row g-4">

    {{-- Left: Event Info --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">

            {{-- Banner --}}
            @if($event->banner_image)
                <img src="{{ asset('storage/' . $event->banner_image) }}"
                     style="width:100%;height:300px;object-fit:cover;">
            @else
                <div style="width:100%;height:300px;
                            background:linear-gradient(135deg,#1a1a2e,#e94560);
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-calendar-event" style="font-size:70px;color:rgba(255,255,255,0.2);"></i>
                </div>
            @endif

            <div class="card-body p-4">

                {{-- Title & Status --}}
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span style="background:rgba(13,202,240,0.1);color:#0dcaf0;
                                     padding:4px 14px;border-radius:20px;
                                     font-size:11px;font-weight:700;
                                     text-transform:uppercase;letter-spacing:1px;">
                            {{ $event->category }}
                        </span>
                        <h4 class="fw-bold mt-2 mb-0">{{ $event->title }}</h4>
                    </div>
                    @if($event->status == 'pending')
                        <span style="background:rgba(255,193,7,0.1);color:#ffc107;
                                     border:1px solid rgba(255,193,7,0.3);
                                     padding:6px 16px;border-radius:20px;
                                     font-size:12px;font-weight:700;white-space:nowrap;">
                            ⏳ Pending
                        </span>
                    @elseif($event->status == 'approved')
                        <span style="background:rgba(25,135,84,0.1);color:#198754;
                                     border:1px solid rgba(25,135,84,0.3);
                                     padding:6px 16px;border-radius:20px;
                                     font-size:12px;font-weight:700;white-space:nowrap;">
                            ✓ Approved
                        </span>
                    @elseif($event->status == 'rejected')
                        <span style="background:rgba(220,53,69,0.1);color:#dc3545;
                                     border:1px solid rgba(220,53,69,0.3);
                                     padding:6px 16px;border-radius:20px;
                                     font-size:12px;font-weight:700;white-space:nowrap;">
                            ✗ Rejected
                        </span>
                    @endif
                </div>

                {{-- Description --}}
                <p style="color:#666;line-height:1.9;font-size:15px;margin-bottom:25px;">
                    {{ $event->description }}
                </p>

                <hr style="border-color:#f0f0f0;">

                {{-- Details Grid --}}
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(13,110,253,0.1);
                                        border-radius:10px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-tag-fill text-primary"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;">
                                    Category
                                </div>
                                <div class="fw-semibold" style="font-size:14px;">{{ $event->category }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(220,53,69,0.1);
                                        border-radius:10px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;">
                                    Venue
                                </div>
                                <div class="fw-semibold" style="font-size:14px;">{{ $event->venue }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(25,135,84,0.1);
                                        border-radius:10px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-calendar-fill text-success"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;">
                                    Date
                                </div>
                                <div class="fw-semibold" style="font-size:14px;">
                                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(255,193,7,0.1);
                                        border-radius:10px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-clock-fill text-warning"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;">
                                    Time
                                </div>
                                <div class="fw-semibold" style="font-size:14px;">
                                    {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(13,202,240,0.1);
                                        border-radius:10px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-ticket-fill text-info"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;">
                                    Ticket
                                </div>
                                <div class="fw-semibold" style="font-size:14px;">
                                    {{ ucfirst($event->ticket_type) }} —
                                    @if($event->ticket_price == 0)
                                        <span style="color:#22c55e;">Free</span>
                                    @else
                                        Rs. {{ number_format($event->ticket_price, 0) }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(111,66,193,0.1);
                                        border-radius:10px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-people-fill" style="color:#6f42c1;"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;">
                                    Seats
                                </div>
                                <div class="fw-semibold" style="font-size:14px;">
                                    {{ $event->booked_seats }}/{{ $event->capacity }} booked
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Right: Actions --}}
    <div class="col-lg-4">
        <div style="position:sticky;top:90px;">

            {{-- Booking Progress --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="font-size:15px;">📊 Booking Progress</h6>
                    @php $percent = $event->capacity > 0 ? ($event->booked_seats / $event->capacity) * 100 : 0; @endphp
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:13px;color:#666;">Booked Seats</span>
                        <span style="font-size:13px;font-weight:700;color:#e94560;">
                            {{ $event->booked_seats }}/{{ $event->capacity }}
                        </span>
                    </div>
                    <div style="background:#f0f0f0;border-radius:10px;height:10px;overflow:hidden;">
                        <div style="width:{{ $percent }}%;height:100%;
                                    background:linear-gradient(135deg,#e94560,#f97316);
                                    border-radius:10px;"></div>
                    </div>
                    <div style="font-size:12px;color:#999;margin-top:8px;">
                        {{ round($percent) }}% capacity filled
                    </div>

                    <hr style="border-color:#f0f0f0;margin:20px 0;">

                    <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                        <span style="color:#666;">Available Seats</span>
                        <span class="fw-bold text-success">
                            {{ $event->capacity - $event->booked_seats }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between" style="font-size:13px;">
                        <span style="color:#666;">Revenue</span>
                        <span class="fw-bold" style="color:#e94560;">
                            Rs. {{ number_format($event->booked_seats * $event->ticket_price, 0) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="card border-0 shadow-sm" style="border-radius:20px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3" style="font-size:15px;">⚡ Quick Actions</h6>
                    <div class="d-flex flex-column gap-3">
                        <a href="{{ route('events.edit', $event) }}"
                           style="background:linear-gradient(135deg,#e94560,#f97316);
                                  color:#fff;padding:13px;border-radius:12px;
                                  font-size:14px;font-weight:700;text-align:center;
                                  text-decoration:none;transition:all 0.3s;
                                  box-shadow:0 5px 15px rgba(233,69,96,0.25);"
                           onmouseover="this.style.transform='translateY(-2px)'"
                           onmouseout="this.style.transform=''">
                            <i class="bi bi-pencil me-2"></i>Edit Event
                        </a>

                        @if(auth()->user()->role === 'organizer')
                        <a href="{{ route('attendance.scan') }}"
                           style="background:#f8f9fa;color:#333;border:2px solid #eee;
                                  padding:13px;border-radius:12px;font-size:14px;
                                  font-weight:700;text-align:center;text-decoration:none;
                                  transition:all 0.3s;"
                           onmouseover="this.style.borderColor='#333'"
                           onmouseout="this.style.borderColor='#eee'">
                            <i class="bi bi-qr-code-scan me-2"></i>Scan QR
                        </a>
                        @endif

                        <form action="{{ route('events.destroy', $event) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this event? This cannot be undone!')">
                            @csrf
                            @method('DELETE')
                            <button style="width:100%;background:rgba(220,53,69,0.1);
                                           color:#dc3545;border:2px solid rgba(220,53,69,0.3);
                                           padding:13px;border-radius:12px;font-size:14px;
                                           font-weight:700;cursor:pointer;transition:all 0.3s;"
                                    onmouseover="this.style.background='#dc3545';this.style.color='#fff'"
                                    onmouseout="this.style.background='rgba(220,53,69,0.1)';this.style.color='#dc3545'">
                                <i class="bi bi-trash me-2"></i>Delete Event
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection