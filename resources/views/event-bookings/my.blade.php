@extends('layouts.app')
@section('title', 'My Event Bookings')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">📅 My Event Bookings</h4>
    <p class="text-muted mb-0">Track your venue bookings & event planning progress</p>
</div>

@if($bookings->isEmpty())
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:rgba(233,69,96,0.1);
                border-radius:25px;display:flex;align-items:center;
                justify-content:center;margin:0 auto 20px;">
        <i class="bi bi-calendar-event" style="font-size:45px;color:#e94560;"></i>
    </div>
    <h5 class="fw-bold">No venue bookings yet</h5>
    <p class="text-muted mb-3">Book a venue for your event and track its progress here.</p>
    <a href="{{ route('venues.index') }}" class="btn btn-outline-danger rounded-pill">Browse Venues</a>
</div>
@endif

@foreach($bookings as $booking)
@php
    $bookingDate = \Carbon\Carbon::parse($booking->booking_date);
    $daysLeft = now()->startOfDay()->diffInDays($bookingDate, false);
    $isPast = $daysLeft < 0;

    // Progress steps
    $steps = [
        ['label' => 'Venue Booked',   'done' => true],
        ['label' => 'Confirmed',      'done' => $booking->status === 'confirmed' || $booking->status === 'attended'],
        ['label' => 'Vendor Hired',   'done' => $hasVendorHired],
        ['label' => 'Invitations Sent', 'done' => (bool) $booking->invitations_sent],
        ['label' => 'Completed',      'done' => $isPast],
    ];
    $completedCount = collect($steps)->where('done', true)->count();
    $progressPercent = round(($completedCount / count($steps)) * 100);
@endphp

<div class="card border-0 shadow-sm mb-4" style="border-radius:20px;overflow:hidden;">
    <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:22px 28px;color:#fff;">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div style="font-size:12px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:1px;">
                    {{ $booking->status === 'cancelled' ? 'Cancelled Booking' : 'Venue Booking' }}
                </div>
                <h5 class="fw-bold mt-1 mb-0">{{ $booking->venue->name ?? 'Venue' }}</h5>
                <div style="font-size:13px;color:rgba(255,255,255,0.6);margin-top:4px;">
                    <i class="bi bi-geo-alt-fill me-1"></i>{{ $booking->venue->city ?? '' }}
                    &nbsp;·&nbsp;
                    <i class="bi bi-calendar-fill me-1"></i>{{ $bookingDate->format('d M Y') }}
                </div>
            </div>

            {{-- Countdown --}}
            @if($booking->status !== 'cancelled')
            <div class="text-center" style="background:rgba(233,69,96,0.15);border:1px solid rgba(233,69,96,0.3);
                        border-radius:14px;padding:10px 20px;">
                @if($isPast)
                    <div style="font-size:20px;font-weight:900;color:#22c55e;">✅</div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.7);">Event Completed</div>
                @elseif($daysLeft == 0)
                    <div style="font-size:20px;font-weight:900;color:#f5a623;">Today! 🎉</div>
                @else
                    <div style="font-size:24px;font-weight:900;color:#e94560;">{{ $daysLeft }}</div>
                    <div style="font-size:11px;color:rgba(255,255,255,0.7);">
                        {{ Str::plural('day', $daysLeft) }} to go
                    </div>
                @endif
            </div>
            @endif
        </div>
    </div>

    <div class="card-body p-4">
        {{-- Progress bar --}}
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-semibold small">Event Planning Progress</span>
            <span class="fw-bold small" style="color:#e94560;">{{ $progressPercent }}%</span>
        </div>
        <div style="background:#f0f0f0;border-radius:10px;height:8px;overflow:hidden;margin-bottom:20px;">
            <div style="width:{{ $progressPercent }}%;height:100%;
                        background:linear-gradient(90deg,#e94560,#f97316);transition:width 0.4s;"></div>
        </div>

        <div class="d-flex flex-wrap gap-3 mb-3">
            @foreach($steps as $step)
            <div class="d-flex align-items-center gap-2" style="font-size:13px;">
                <div style="width:22px;height:22px;border-radius:50%;
                            background:{{ $step['done'] ? '#22c55e' : '#e9ecef' }};
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi {{ $step['done'] ? 'bi-check' : 'bi-dash' }}"
                       style="color:{{ $step['done'] ? '#fff' : '#adb5bd' }};font-size:13px;"></i>
                </div>
                <span style="color:{{ $step['done'] ? '#1a1a2e' : '#adb5bd' }};font-weight:{{ $step['done'] ? '600' : '400' }};">
                    {{ $step['label'] }}
                </span>
            </div>
            @endforeach
        </div>

        @if(!$booking->invitations_sent && $booking->status !== 'cancelled')
        <form action="{{ route('venue-bookings.invitations-sent', $booking) }}" method="POST">
            @csrf
            <button type="submit"
                    style="background:#fff;color:#e94560;border:2px solid #e94560;
                           padding:8px 18px;border-radius:20px;font-size:13px;font-weight:700;cursor:pointer;">
                <i class="bi bi-envelope-check me-1"></i>Mark Invitations as Sent
            </button>
        </form>
        @endif
    </div>
</div>
@endforeach

@endsection