@extends('layouts.app')
@section('title', 'Venue Detail')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('venues.index') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0">Venue Detail</h4>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
            @if($venue->image)
                <img src="{{ asset('storage/' . $venue->image) }}"
                     style="width:100%;height:350px;object-fit:cover;">
            @else
                <div style="width:100%;height:300px;
                            background:linear-gradient(135deg,#1a1a2e,#0d6efd);
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-building" style="font-size:70px;color:rgba(255,255,255,0.2);"></i>
                </div>
            @endif
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <span style="background:rgba(13,110,253,0.1);color:#0d6efd;
                                     padding:4px 14px;border-radius:20px;font-size:12px;font-weight:700;">
                            {{ $venue->category }}
                        </span>
                        <h4 class="fw-bold mt-2 mb-1">{{ $venue->name }}</h4>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-star-fill text-warning"></i>
                            <span class="fw-semibold">{{ $venue->average_rating ?: 'New' }}</span>
                            <span class="text-muted small">({{ $venue->reviews_count }} {{ Str::plural('review', $venue->reviews_count) }})</span>
                        </div>
                    </div>
                    @include('partials.wishlist-button', ['model' => $venue, 'type' => 'venue'])
                </div>

                <p style="color:#555;line-height:1.9;font-size:15px;">{{ $venue->description }}</p>
                <hr style="border-color:#f0f0f0;">

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(220,53,69,0.1);
                                        border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;">Address</div>
                                <div class="fw-semibold">{{ $venue->address }}, {{ $venue->city }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(13,110,253,0.1);
                                        border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-people-fill text-primary"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;">Capacity</div>
                                <div class="fw-semibold">{{ $venue->min_capacity }}–{{ $venue->max_capacity }} Guests</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Amenities --}}
                @if($venue->amenities && count($venue->amenities) > 0)
                <h6 class="fw-bold mb-3">Amenities</h6>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach($venue->amenities as $amenity)
                    <span style="background:#f8f9fa;border:1px solid #eee;
                                 padding:6px 16px;border-radius:20px;font-size:13px;font-weight:600;">
                        ✓ {{ $amenity }}
                    </span>
                    @endforeach
                </div>
                @endif

                {{-- Availability --}}
                <h6 class="fw-bold mb-3">📅 Availability</h6>
                <div class="d-flex flex-wrap gap-2">
                    @for($i = 0; $i < 14; $i++)
                    @php
                        $date = now()->addDays($i);
                        $dateStr = $date->format('Y-m-d');
                        $isBooked = in_array($dateStr, $bookedDates);
                    @endphp
                    <div style="padding:8px 14px;border-radius:10px;text-align:center;
                                background:{{ $isBooked ? 'rgba(220,53,69,0.1)' : 'rgba(25,135,84,0.1)' }};
                                border:1px solid {{ $isBooked ? 'rgba(220,53,69,0.2)' : 'rgba(25,135,84,0.2)' }};">
                        <div style="font-size:11px;color:#999;">{{ $date->format('D') }}</div>
                        <div style="font-size:13px;font-weight:700;
                                    color:{{ $isBooked ? '#dc3545' : '#198754' }};">
                            {{ $date->format('d') }}
                        </div>
                        <div style="font-size:10px;color:{{ $isBooked ? '#dc3545' : '#198754' }};">
                            {{ $isBooked ? '❌' : '✅' }}
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    {{-- Booking Card --}}
    <div class="col-lg-4">
        <div style="position:sticky;top:90px;">
            <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
                <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:25px;">
                    <div style="font-size:13px;color:rgba(255,255,255,0.5);margin-bottom:5px;">Price Per Day</div>
                    <div style="font-size:38px;font-weight:900;
                                background:linear-gradient(135deg,#e94560,#f97316);
                                -webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                        Rs. {{ number_format($venue->price_per_day, 0) }}
                    </div>
                    @if($venue->price_per_hour)
                    <div style="font-size:13px;color:rgba(255,255,255,0.4);margin-top:5px;">
                        Rs. {{ number_format($venue->price_per_hour, 0) }} per hour
                    </div>
                    @endif
                </div>
                <div class="p-4">
                    <form action="{{ route('venues.book', $venue) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size:13px;">Select Date *</label>
                            <input type="date" name="booking_date" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:12px 16px;"
                                   min="{{ now()->addDay()->format('Y-m-d') }}"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'" required>
                        </div>
                        <button type="submit"
                                style="width:100%;background:linear-gradient(135deg,#e94560,#f97316);
                                       color:#fff;border:none;padding:14px;border-radius:12px;
                                       font-size:15px;font-weight:700;cursor:pointer;">
                            <i class="bi bi-calendar-check me-2"></i>Book Venue
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.reviews-section', ['model' => $venue, 'type' => 'venue'])

@endsection