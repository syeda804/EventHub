@extends('layouts.app')
@section('title', 'Package Detail')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('packages.index') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0">Package Detail</h4>
</div>

@php
    $colors = [
        'basic'   => ['#6c757d', '#adb5bd', '🥉'],
        'premium' => ['#0d6efd', '#60a5fa', '🥈'],
        'vip'     => ['#e94560', '#f97316', '👑'],
    ];
    $color = $colors[$package->type] ?? $colors['basic'];
@endphp

<div class="row g-4 justify-content-center">
    <div class="col-lg-8">

        {{-- Package Header --}}
        <div class="card border-0 shadow mb-4" style="border-radius:24px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,{{ $color[0] }},{{ $color[1] }});padding:50px;text-align:center;">
                <div style="font-size:60px;margin-bottom:15px;">{{ $color[2] }}</div>
                <h2 style="color:#fff;font-weight:900;margin-bottom:10px;">{{ $package->title }}</h2>
                <p style="color:rgba(255,255,255,0.75);font-size:16px;margin-bottom:25px;">{{ $package->description }}</p>
                <div style="font-size:48px;font-weight:900;color:#fff;">
                    Rs. {{ number_format($package->price, 0) }}
                </div>
                <div style="color:rgba(255,255,255,0.6);margin-top:5px;">per event</div>
            </div>
            <div class="card-body p-5">
                <h5 class="fw-bold mb-4">What's Included:</h5>
                <div class="row g-3">
                    @foreach($package->features as $feature)
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3 p-3"
                             style="background:#f8f9fa;border-radius:12px;">
                            <div style="width:35px;height:35px;
                                        background:linear-gradient(135deg,{{ $color[0] }},{{ $color[1] }});
                                        border-radius:10px;display:flex;align-items:center;
                                        justify-content:center;flex-shrink:0;">
                                <i class="bi bi-check-lg text-white"></i>
                            </div>
                            <span class="fw-semibold" style="font-size:15px;">{{ $feature }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>

                <hr style="border-color:#f0f0f0;margin:30px 0;">

                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('packages.checkout', $package) }}"
   style="display:block;text-align:center;
          background:linear-gradient(135deg,{{ $color[0] }},{{ $color[1] }});
          color:#fff;padding:14px;border-radius:12px;
          font-size:15px;font-weight:700;text-decoration:none;">
    Select {{ $package->title }} →
</a>
                    <a href="{{ route('vendors.index') }}"
                       style="background:#f8f9fa;color:#333;border:2px solid #eee;
                              padding:15px 30px;border-radius:12px;font-size:15px;
                              font-weight:700;text-decoration:none;">
                        <i class="bi bi-shop me-2"></i>Browse Vendors
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection