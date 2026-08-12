@extends('layouts.app')
@section('title', 'Package Checkout')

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

        <div class="card border-0 shadow-sm" style="border-radius:24px;overflow:hidden;">

            {{-- Header --}}
            <div style="background:linear-gradient(135deg,{{ $color[0] }},{{ $color[1] }});padding:40px;text-align:center;">
                <div style="font-size:50px;margin-bottom:10px;">{{ $color[2] }}</div>
                <h3 style="color:#fff;font-weight:900;margin:0;">{{ $package->title }}</h3>
                <p style="color:rgba(255,255,255,0.75);margin-top:8px;">{{ $package->description }}</p>
                <div style="font-size:42px;font-weight:900;color:#fff;margin-top:15px;">
                    Rs. {{ number_format($package->price, 0) }}
                </div>
            </div>

            {{-- Features --}}
            <div class="p-4">
                <h6 class="fw-bold mb-3">Package Includes:</h6>
                <div class="mb-4">
                    @foreach($package->features as $feature)
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div style="width:24px;height:24px;background:rgba(233,69,96,0.1);
                                    border-radius:50%;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-check-lg text-danger" style="font-size:12px;"></i>
                        </div>
                        <span style="font-size:14px;">{{ $feature }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div style="background:#f8f9fa;border-radius:12px;padding:16px;margin-bottom:20px;">
                    <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                        <span style="color:#666;">Package</span>
                        <span class="fw-semibold">{{ $package->title }}</span>
                    </div>
                    <hr style="border-color:#eee;">
                    <div class="d-flex justify-content-between">
                        <span style="font-weight:700;font-size:15px;">Total</span>
                        <span style="font-weight:900;font-size:20px;color:#e94560;">
                            Rs. {{ number_format($package->price, 0) }}
                        </span>
                    </div>
                </div>

                {{-- Pay Button --}}
                <form action="{{ route('packages.book', $package) }}" method="POST">
                    @csrf
                    <button type="submit"
                            style="width:100%;background:linear-gradient(135deg,#e94560,#f97316);
                                   color:#fff;border:none;padding:16px;border-radius:12px;
                                   font-size:15px;font-weight:700;cursor:pointer;">
                        <i class="bi bi-credit-card me-2"></i>Pay with Stripe
                    </button>
                </form>

                <div class="text-center mt-3" style="font-size:12px;color:#999;">
                    <i class="bi bi-shield-check me-1"></i>Secured by Stripe
                </div>

                <a href="{{ route('packages.index') }}"
                   class="d-block text-center mt-3"
                   style="color:#666;font-size:13px;text-decoration:none;">
                    ← Back to Packages
                </a>
            </div>
        </div>
    </div>
</div>

@endsection