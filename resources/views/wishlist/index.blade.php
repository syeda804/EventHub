@extends('layouts.app')
@section('title', 'My Wishlist')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">❤️ My Wishlist</h4>
    <p class="text-muted mb-0">Your saved venues, vendors & packages</p>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

@php
    $isEmpty = $venues->isEmpty() && $vendors->isEmpty() && $packages->isEmpty();
@endphp

@if($isEmpty)
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:rgba(233,69,96,0.1);
                border-radius:25px;display:flex;align-items:center;
                justify-content:center;margin:0 auto 20px;">
        <i class="bi bi-heart" style="font-size:45px;color:#e94560;"></i>
    </div>
    <h5 class="fw-bold">Your wishlist is empty</h5>
    <p class="text-muted mb-3">Tap the heart icon on any venue, vendor, or package to save it here.</p>
    <div class="d-flex gap-2 justify-content-center flex-wrap">
        <a href="{{ route('venues.index') }}" class="btn btn-outline-primary rounded-pill">Browse Venues</a>
        <a href="{{ route('vendors.index') }}" class="btn btn-outline-danger rounded-pill">Browse Vendors</a>
        <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary rounded-pill">Browse Packages</a>
    </div>
</div>
@endif

{{-- Venues --}}
@if($venues->isNotEmpty())
<div class="d-flex align-items-center gap-2 mb-3">
    <h6 class="fw-bold mb-0" style="font-size:16px;">🏢 Venues</h6>
    <span style="background:rgba(13,110,253,0.1);color:#0d6efd;padding:3px 12px;
                 border-radius:20px;font-size:12px;font-weight:700;">{{ $venues->count() }}</span>
</div>
<div class="row g-4 mb-5">
    @foreach($venues as $venue)
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div style="height:200px;position:relative;overflow:hidden;">
                @include('components.wishlist-button', ['model' => $venue, 'type' => 'venue', 'style' => 'floating'])
                @if($venue->image)
                    <img src="{{ asset('storage/' . $venue->image) }}"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;
                                background:linear-gradient(135deg,#1a1a2e,#0d6efd);
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-building" style="font-size:50px;color:rgba(255,255,255,0.3);"></i>
                    </div>
                @endif
                <div style="position:absolute;top:12px;left:12px;">
                    <span style="background:rgba(0,0,0,0.7);color:#fff;padding:4px 12px;
                                 border-radius:20px;font-size:11px;font-weight:700;">
                        {{ $venue->category }}
                    </span>
                </div>
            </div>
            <div class="card-body p-4">
                <h6 class="fw-bold mb-2" style="font-size:16px;">{{ $venue->name }}</h6>
                <div style="font-size:13px;color:#888;margin-bottom:5px;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $venue->city }}{{ $venue->area ? ', ' . $venue->area : '' }}
                </div>
                <div class="d-flex align-items-center gap-1 mb-3">
                    <i class="bi bi-star-fill text-warning" style="font-size:12px;"></i>
                    <span style="font-size:13px;font-weight:600;">{{ $venue->average_rating ?: 'New' }}</span>
                    <span class="text-muted" style="font-size:11px;">({{ $venue->reviews_count }})</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div style="font-size:11px;color:#999;">Per Day</div>
                        <div style="font-size:18px;font-weight:900;
                                    background:linear-gradient(135deg,#e94560,#f97316);
                                    -webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                            Rs. {{ number_format($venue->price_per_day, 0) }}
                        </div>
                    </div>
                    <a href="{{ route('venues.show', $venue) }}"
                       style="background:linear-gradient(135deg,#e94560,#f97316);
                              color:#fff;padding:9px 20px;border-radius:20px;
                              font-size:13px;font-weight:700;text-decoration:none;">
                        View
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Vendors --}}
@if($vendors->isNotEmpty())
<div class="d-flex align-items-center gap-2 mb-3">
    <h6 class="fw-bold mb-0" style="font-size:16px;">🎪 Vendors</h6>
    <span style="background:rgba(233,69,96,0.1);color:#e94560;padding:3px 12px;
                 border-radius:20px;font-size:12px;font-weight:700;">{{ $vendors->count() }}</span>
</div>
<div class="row g-4 mb-5">
    @foreach($vendors as $vendor)
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div style="height:180px;position:relative;overflow:hidden;">
                @include('components.wishlist-button', ['model' => $vendor, 'type' => 'vendor', 'style' => 'floating'])
                @if($vendor->portfolio_image)
                    <img src="{{ asset('storage/' . $vendor->portfolio_image) }}"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;
                                background:linear-gradient(135deg,#1a1a2e,#e94560);
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-shop" style="font-size:50px;color:rgba(255,255,255,0.3);"></i>
                    </div>
                @endif
                <div style="position:absolute;top:12px;left:12px;">
                    <span style="background:rgba(0,0,0,0.7);color:#fff;padding:4px 12px;
                                 border-radius:20px;font-size:11px;font-weight:700;">
                        {{ $vendor->category }}
                    </span>
                </div>
            </div>
            <div class="card-body p-4">
                <h6 class="fw-bold mb-1" style="font-size:16px;">{{ $vendor->business_name }}</h6>
                @if(count($vendor->badges) > 0)
                <div class="d-flex flex-wrap gap-1 mb-1">
                    @foreach($vendor->badges as $badge)
                    <span style="background:{{ $badge['color'] }}15;color:{{ $badge['color'] }};
                                 padding:1px 8px;border-radius:10px;font-size:9.5px;font-weight:700;">
                        <i class="bi {{ $badge['icon'] }}"></i> {{ $badge['label'] }}
                    </span>
                    @endforeach
                </div>
                @endif
                <div class="d-flex align-items-center gap-1 mb-2">
                    <i class="bi bi-star-fill text-warning" style="font-size:12px;"></i>
                    <span style="font-size:13px;font-weight:600;">{{ $vendor->average_rating ?: 'New' }}</span>
                    <span style="font-size:12px;color:#999;">({{ $vendor->reviews_count }} reviews)</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div style="font-size:11px;color:#999;">Starting From</div>
                        <div style="font-size:18px;font-weight:900;
                                    background:linear-gradient(135deg,#e94560,#f97316);
                                    -webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                            Rs. {{ number_format($vendor->price_from, 0) }}
                        </div>
                    </div>
                    <a href="{{ route('vendors.show', $vendor) }}"
                       style="background:linear-gradient(135deg,#e94560,#f97316);
                              color:#fff;padding:9px 20px;border-radius:20px;
                              font-size:13px;font-weight:700;text-decoration:none;">
                        View
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Packages --}}
@if($packages->isNotEmpty())
<div class="d-flex align-items-center gap-2 mb-3">
    <h6 class="fw-bold mb-0" style="font-size:16px;">📦 Packages</h6>
    <span style="background:rgba(111,66,193,0.1);color:#6f42c1;padding:3px 12px;
                 border-radius:20px;font-size:12px;font-weight:700;">{{ $packages->count() }}</span>
</div>
<div class="row g-4 mb-4">
    @foreach($packages as $package)
    @php
        $colors = [
            'basic'   => ['#6c757d', '#495057', '🥉'],
            'premium' => ['#2563eb', '#1d4ed8', '🥈'],
            'vip'     => ['#e94560', '#c81e4a', '👑'],
        ];
        $color = $colors[$package->type] ?? $colors['basic'];
    @endphp
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div style="background:linear-gradient(145deg,{{ $color[0] }},{{ $color[1] }});
                        padding:20px 20px 16px;position:relative;color:#fff;">
                @include('components.wishlist-button', ['model' => $package, 'type' => 'package', 'style' => 'floating'])
                <div style="font-size:30px;margin-bottom:6px;">{{ $color[2] }}</div>
                <h6 class="fw-bold mb-0" style="font-size:16px;">{{ $package->title }}</h6>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small mb-3">{{ $package->description }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div style="font-size:11px;color:#999;">Per Event</div>
                        <div style="font-size:18px;font-weight:900;
                                    background:linear-gradient(135deg,#e94560,#f97316);
                                    -webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                            Rs. {{ number_format($package->price, 0) }}
                        </div>
                    </div>
                    <a href="{{ route('packages.show', $package) }}"
                       style="background:linear-gradient(135deg,#e94560,#f97316);
                              color:#fff;padding:9px 20px;border-radius:20px;
                              font-size:13px;font-weight:700;text-decoration:none;">
                        View
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection
