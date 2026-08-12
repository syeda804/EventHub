@extends('layouts.app')
@section('title', 'Event Packages')

@section('content')

<div class="text-center mb-5">
    <h4 class="fw-bold mb-2">Event Packages</h4>
    <p class="text-muted">Choose the perfect package for your event</p>
</div>

<div class="row g-4 justify-content-center">
    @foreach($packages as $package)
    @php
        $colors = [
            'basic'   => ['#6c757d', '#495057', '🥉'],
            'premium' => ['#2563eb', '#1d4ed8', '🥈'],
            'vip'     => ['#e94560', '#c81e4a', '👑'],
        ];
        $color = $colors[$package->type] ?? $colors['basic'];
        $isVip = $package->type == 'vip';
    @endphp
    <div class="col-xl-4 col-md-6">
        <div class="pkg-card {{ $isVip ? 'pkg-card-featured' : '' }}"
             style="--accent1: {{ $color[0] }}; --accent2: {{ $color[1] }};">

            @if($isVip)
            <div class="pkg-ribbon">MOST POPULAR</div>
            @endif

            {{-- Header --}}
            <div class="pkg-header">
                @include('partials.wishlist-button', ['model' => $package, 'type' => 'package', 'style' => 'floating'])
                <div class="pkg-icon">{{ $color[2] }}</div>
                <h4 class="pkg-title">{{ $package->title }}</h4>
                <p class="pkg-subtitle">{{ $package->description }}</p>
                <div class="pkg-price-wrap">
                    <div class="pkg-price">
                        <span class="pkg-currency">Rs.</span>{{ number_format($package->price, 0) }}
                    </div>
                    <div class="pkg-per">per event</div>
                </div>
            </div>

            {{-- Features --}}
            <div class="pkg-body">
                <div class="pkg-features">
                    @foreach($package->features as $feature)
                    <div class="pkg-feature-row">
                        <div class="pkg-check-circle">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <span>{{ $feature }}</span>
                    </div>
                    @endforeach
                </div>

                <a href="{{ route('packages.show', $package) }}" class="pkg-btn">
                    Select {{ $package->title }}
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Compare --}}
<div class="card border-0 shadow-sm mt-5" style="border-radius:20px;overflow:hidden;">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-4 text-center">Package Comparison</h6>
        <div class="table-responsive">
            <table class="table align-middle text-center mb-0">
                <thead style="background:#f8f9fa;">
                    <tr>
                        <th class="text-start py-3 px-4">Feature</th>
                        @foreach($packages as $p)
                            <th class="py-3">{{ $p->title }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @php
                        $allFeatures = $packages->flatMap(fn($p) => $p->features)->unique()->values();
                    @endphp
                    @foreach($allFeatures as $feature)
                    <tr style="border-bottom:1px solid #f5f5f5;">
                        <td class="text-start px-4 py-3 fw-semibold" style="font-size:14px;">{{ $feature }}</td>
                        @foreach($packages as $p)
                            <td class="py-3">
                                @if(in_array($feature, $p->features))
                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                @else
                                    <i class="bi bi-x-circle-fill text-danger fs-5"></i>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                    <tr style="background:#f8f9fa;">
                        <td class="text-start px-4 py-3 fw-bold">Price</td>
                        @foreach($packages as $p)
                            <td class="py-3 fw-bold" style="color:#e94560;">
                                Rs. {{ number_format($p->price, 0) }}
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.pkg-card {
    position: relative;
    background: #fff;
    border-radius: 26px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06), 0 2px 8px rgba(0,0,0,0.04);
    transition: transform 0.35s cubic-bezier(.2,.8,.2,1), box-shadow 0.35s ease;
    border: 1px solid rgba(0,0,0,0.04);
}
.pkg-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.14), 0 8px 20px rgba(0,0,0,0.08);
}
.pkg-card-featured {
    transform: scale(1.03);
    box-shadow: 0 20px 45px rgba(233,69,96,0.18), 0 8px 20px rgba(0,0,0,0.06);
}
.pkg-card-featured:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 30px 60px rgba(233,69,96,0.25), 0 10px 25px rgba(0,0,0,0.08);
}

.pkg-ribbon {
    position: absolute;
    top: 18px;
    right: -34px;
    background: linear-gradient(135deg, #ffd166, #ffb703);
    color: #3d2b00;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.5px;
    padding: 6px 40px;
    transform: rotate(45deg);
    z-index: 5;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

.pkg-header {
    position: relative;
    flex-shrink: 0;
    background: linear-gradient(145deg, var(--accent1), var(--accent2));
    padding: 42px 30px 34px;
    text-align: center;
    color: #fff;
    overflow: hidden;
}
.pkg-header::before {
    content: '';
    position: absolute;
    top: -60%;
    left: -20%;
    width: 140%;
    height: 140%;
    background: radial-gradient(circle at 30% 20%, rgba(255,255,255,0.18), transparent 60%);
    pointer-events: none;
}

.pkg-icon {
    font-size: 42px;
    margin-bottom: 12px;
    filter: drop-shadow(0 4px 6px rgba(0,0,0,0.2));
}
.pkg-title {
    font-weight: 800;
    font-size: 22px;
    margin-bottom: 6px;
    letter-spacing: 0.3px;
}
.pkg-subtitle {
    font-size: 13.5px;
    color: rgba(255,255,255,0.85);
    margin: 0 auto;
    max-width: 220px;
    line-height: 1.4;
}
.pkg-price-wrap {
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px solid rgba(255,255,255,0.2);
}
.pkg-price {
    font-size: 40px;
    font-weight: 900;
    line-height: 1;
}
.pkg-currency {
    font-size: 18px;
    font-weight: 700;
    margin-right: 4px;
    vertical-align: middle;
}
.pkg-per {
    font-size: 12.5px;
    color: rgba(255,255,255,0.65);
    margin-top: 6px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.pkg-body {
    padding: 32px 30px 30px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.pkg-features {
    flex: 1;
    margin-bottom: 24px;
}
.pkg-feature-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    font-size: 14.5px;
    font-weight: 500;
    color: #2b2b2b;
    border-bottom: 1px dashed #f0f0f0;
}
.pkg-feature-row:last-child { border-bottom: none; }

.pkg-check-circle {
    width: 26px;
    height: 26px;
    flex-shrink: 0;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent1), var(--accent2));
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 13px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

.pkg-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--accent1), var(--accent2));
    color: #fff;
    padding: 15px;
    border-radius: 14px;
    font-size: 15px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}
.pkg-btn:hover {
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.22);
}
</style>

@endsection