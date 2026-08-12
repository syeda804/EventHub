@extends('layouts.app')
@section('title', 'Booking Successful')

@section('content')

@php
    $colors = [
        'basic'   => ['#6c757d', '#adb5bd', '🥉'],
        'premium' => ['#0d6efd', '#60a5fa', '🥈'],
        'vip'     => ['#e94560', '#f97316', '👑'],
    ];
    $color = $colors[$package->type] ?? $colors['basic'];
@endphp

<div class="row justify-content-center">
    <div class="col-lg-6">

        <div class="card border-0 shadow" style="border-radius:24px;overflow:hidden;">

            {{-- Success Header --}}
            <div style="background:linear-gradient(135deg,#22c55e,#16a34a);padding:50px 40px;text-align:center;">
                <div style="width:80px;height:80px;background:rgba(255,255,255,0.2);border-radius:50%;
                            display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                    <i class="bi bi-check-lg" style="font-size:40px;color:#fff;"></i>
                </div>
                <h3 style="color:#fff;font-weight:900;margin-bottom:8px;">Payment Successful!</h3>
                <p style="color:rgba(255,255,255,0.85);margin:0;">Your booking has been confirmed</p>
            </div>

            {{-- Booking Details --}}
            <div class="p-4">

                @if($booking ?? null)
                <div style="background:#f8f9fa;border-radius:12px;padding:16px;margin-bottom:20px;">
                    <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                        <span style="color:#666;">Booking Reference</span>
                        <span class="fw-bold" style="color:#e94560;">{{ $booking->booking_reference }}</span>
                    </div>
                    <div class="d-flex justify-content-between" style="font-size:13px;">
                        <span style="color:#666;">Status</span>
                        <span style="background:rgba(34,197,94,0.1);color:#16a34a;padding:3px 12px;
                                     border-radius:20px;font-weight:700;">✓ Paid</span>
                    </div>
                </div>
                @endif

                <div class="d-flex align-items-center gap-3 mb-3 p-3"
                     style="background:linear-gradient(135deg,{{ $color[0] }},{{ $color[1] }});border-radius:14px;">
                    <div style="font-size:36px;">{{ $color[2] }}</div>
                    <div>
                        <h6 style="color:#fff;font-weight:800;margin:0;">{{ $package->title }}</h6>
                        <span style="color:rgba(255,255,255,0.8);font-size:13px;">{{ $package->description }}</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 px-1">
                    <span class="fw-semibold" style="color:#666;">Amount Paid</span>
                    <span style="font-weight:900;font-size:22px;color:#e94560;">
                        Rs. {{ number_format($package->price, 0) }}
                    </span>
                </div>

                <div class="d-flex gap-3">
                    <a href="{{ route('packages.mine') }}"
                       style="flex:1;text-align:center;background:linear-gradient(135deg,{{ $color[0] }},{{ $color[1] }});
                              color:#fff;padding:14px;border-radius:12px;font-weight:700;text-decoration:none;">
                        View My Packages
                    </a>
                    <a href="{{ route('packages.index') }}"
                       style="flex:1;text-align:center;background:#f8f9fa;color:#333;border:2px solid #eee;
                              padding:12px;border-radius:12px;font-weight:700;text-decoration:none;">
                        Browse Packages
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection