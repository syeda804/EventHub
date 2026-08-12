@extends('layouts.app')
@section('title', 'Vendor Marketplace')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h4 class="fw-bold mb-1">Vendor Marketplace</h4>
        <p class="text-muted mb-0">Find the best vendors for your event</p>
    </div>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('vendors.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-3 col-6">
                    <select name="category" class="form-select border-0 bg-light" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach(['Photography','Catering','Decoration','Sound','Security'] as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-6">
                    <select name="city" class="form-select border-0 bg-light">
                        <option value="">All Cities</option>
                        @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad'] as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-6">
                    <input type="text" name="area" class="form-control border-0 bg-light"
                           placeholder="Area (e.g. DHA, Gulshan, F-7)" value="{{ request('area') }}">
                </div>
                <div class="col-md-2 col-6">
                    <button class="btn btn-primary w-100 rounded-pill">Search</button>
                </div>
                @if(request('category') || request('city') || request('area') || request('price_max') || request('min_rating'))
                    <div class="col-md-1 col-6">
                        <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary w-100 rounded-pill"><i class="bi bi-x-lg"></i></a>
                    </div>
                @endif
            </div>
            <div class="row g-2 mt-1">
                <div class="col-md-3 col-6">
                    <input type="number" name="price_max" class="form-control border-0 bg-light"
                           placeholder="Max Budget (Rs.)" value="{{ request('price_max') }}">
                </div>
                <div class="col-md-3 col-6">
                    <select name="min_rating" class="form-select border-0 bg-light" onchange="this.form.submit()">
                        <option value="">Any Rating</option>
                        @foreach([4,3,2,1] as $r)
                            <option value="{{ $r }}" {{ request('min_rating') == $r ? 'selected' : '' }}>{{ $r }}+ ⭐</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

@if($vendors->count() > 0)
<div class="row g-4">
    @foreach($vendors as $vendor)
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">

            {{-- Image --}}
            <div style="height:180px;position:relative;overflow:hidden;">
                @include('partials.wishlist-button', ['model' => $vendor, 'type' => 'vendor', 'style' => 'floating'])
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
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @foreach($vendor->badges as $badge)
                    <span style="background:{{ $badge['color'] }}15;color:{{ $badge['color'] }};
                                 padding:2px 10px;border-radius:12px;font-size:10.5px;font-weight:700;">
                        <i class="bi {{ $badge['icon'] }}"></i> {{ $badge['label'] }}
                    </span>
                    @endforeach
                </div>
                @endif

                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning" style="font-size:12px;"></i>
                        <span style="font-size:13px;font-weight:600;">{{ $vendor->average_rating ?: 'New' }}</span>
                        <span style="font-size:12px;color:#999;">
                            ({{ $vendor->reviews_count }} reviews · {{ $vendor->events_completed }} events)
                        </span>
                    </div>
                    @include('partials.compare-checkbox', ['type' => 'vendor', 'id' => $vendor->id, 'name' => $vendor->business_name])
                </div>

                <div style="font-size:13px;color:#888;margin-bottom:5px;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $vendor->location }}{{ $vendor->area ? ' — ' . $vendor->area : '' }}
                </div>

                <div style="font-size:13px;color:#888;margin-bottom:15px;">
                    <i class="bi bi-telephone-fill text-primary me-1"></i>{{ $vendor->phone }}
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
                        Hire
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:rgba(233,69,96,0.1);
                border-radius:25px;display:flex;align-items:center;
                justify-content:center;margin:0 auto 20px;">
        <i class="bi bi-shop" style="font-size:45px;color:#e94560;"></i>
    </div>
    <h5 class="fw-bold">No vendors found</h5>
    <p class="text-muted">Be the first to register as a vendor!</p>
</div>
@endif

@include('partials.compare-bar', ['type' => 'vendor', 'compareRoute' => route('vendors.compare')])

@endsection