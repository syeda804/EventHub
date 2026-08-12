@extends('layouts.app')
@section('title', 'My Packages')

@section('content')

@php
    $colors = [
        'basic'   => ['#6c757d', '#adb5bd', '🥉'],
        'premium' => ['#0d6efd', '#60a5fa', '🥈'],
        'vip'     => ['#e94560', '#f97316', '👑'],
    ];
    $totalSpent = $bookings->sum('amount');
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">My Packages</h4>
        <p class="text-muted mb-0" style="font-size:14px;">All your booked event packages</p>
    </div>
    <a href="{{ route('packages.index') }}"
       style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;padding:10px 22px;
              border-radius:10px;font-weight:700;text-decoration:none;font-size:14px;">
        <i class="bi bi-search me-1"></i>Browse Packages
    </a>
</div>

{{-- Stats Row --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
            <div style="font-size:28px;font-weight:900;color:#333;">{{ $bookings->count() }}</div>
            <small class="text-muted">Total Packages</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
            <div style="font-size:28px;font-weight:900;color:#16a34a;">{{ $bookings->count() }}</div>
            <small class="text-muted">Confirmed</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
            <div style="font-size:28px;font-weight:900;color:#e94560;">Rs. {{ number_format($totalSpent, 0) }}</div>
            <small class="text-muted">Total Spent</small>
        </div>
    </div>
</div>

{{-- Bookings List --}}
@forelse($bookings as $booking)
    @php $color = $colors[$booking->package->type] ?? $colors['basic']; @endphp
    <div class="card border-0 shadow-sm mb-3" style="border-radius:18px;overflow:hidden;">

        {{-- Header strip --}}
        <div style="background:linear-gradient(135deg,{{ $color[0] }},{{ $color[1] }});padding:16px 24px;
                    display:flex;justify-content:space-between;align-items:center;">
            <div style="color:#fff;">
                <small style="opacity:0.75;letter-spacing:0.5px;">BOOKING REFERENCE</small><br>
                <strong style="font-size:15px;">{{ $booking->booking_reference }}</strong>
            </div>
            <span style="background:rgba(255,255,255,0.25);color:#fff;padding:5px 16px;
                         border-radius:20px;font-size:13px;font-weight:700;">
                <i class="bi bi-check-circle-fill me-1"></i>Paid
            </span>
        </div>

        {{-- Body --}}
        <div class="p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div style="width:50px;height:50px;background:linear-gradient(135deg,{{ $color[0] }},{{ $color[1] }});
                            border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                    {{ $color[2] }}
                </div>
                <div>
                    <h6 class="fw-bold mb-1">{{ $booking->package->title }}</h6>
                    <small class="text-muted">
                        <i class="bi bi-calendar3 me-1"></i>{{ $booking->created_at->format('d M Y') }}
                    </small>
                </div>
            </div>
            <div class="text-end">
                <div class="fw-bold" style="font-size:20px;color:#e94560;">
                    Rs. {{ number_format($booking->amount, 0) }}
                </div>
                <small class="text-muted">per event</small>
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-5">
        <div style="font-size:50px;margin-bottom:15px;">📦</div>
        <h6 class="fw-bold">Aap ne abhi tak koi package book nahi kiya</h6>
        <p class="text-muted" style="font-size:14px;">Event packages browse karke apni pehli booking karain</p>
        <a href="{{ route('packages.index') }}"
           style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;padding:12px 28px;
                  border-radius:12px;font-weight:700;text-decoration:none;display:inline-block;margin-top:10px;">
            Browse Packages
        </a>
    </div>
@endforelse

@endsection