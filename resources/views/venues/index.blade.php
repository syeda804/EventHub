@extends('layouts.app')
@section('title', 'Browse Venues')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h4 class="fw-bold mb-1">Venue Marketplace</h4>
        <p class="text-muted mb-0">Find the perfect venue for your event</p>
    </div>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('venues.index') }}">
            <div class="row g-2">
                <div class="col-md-2 col-6">
                    <select name="city" class="form-select border-0 bg-light">
                        <option value="">All Cities</option>
                        @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta'] as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6">
                    <input type="text" name="area" class="form-control border-0 bg-light"
                           placeholder="Area (e.g. Clifton)" value="{{ request('area') }}">
                </div>
                <div class="col-md-2 col-6">
                    <select name="venue_type" class="form-select border-0 bg-light">
                        <option value="">Indoor / Outdoor</option>
                        @foreach(['Indoor','Outdoor'] as $type)
                            <option value="{{ $type }}" {{ request('venue_type') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 col-6">
                    <select name="category" class="form-select border-0 bg-light">
                        <option value="">All Types</option>
                        @foreach(['Wedding Hall','Banquet Hall','Conference Room','Concert Arena','Birthday Hall','Rooftop','Farmhouse'] as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-6">
                    <input type="number" name="guests" class="form-control border-0 bg-light"
                           placeholder="Min Guests" value="{{ request('guests') }}">
                </div>
                <div class="col-md-1 col-6">
                    <button class="btn btn-primary w-100 rounded-pill">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="row g-2 mt-1">
                <div class="col-md-2 col-6">
                    <input type="number" name="price_min" class="form-control border-0 bg-light"
                           placeholder="Min Price (Rs.)" value="{{ request('price_min') }}">
                </div>
                <div class="col-md-2 col-6">
                    <input type="number" name="price_max" class="form-control border-0 bg-light"
                           placeholder="Max Price (Rs.)" value="{{ request('price_max') }}">
                </div>
                <div class="col-md-6 col-12 d-flex align-items-center gap-3 flex-wrap">
                    <label class="d-flex align-items-center gap-2" style="font-size:13px;cursor:pointer;">
                        <input type="checkbox" name="ac" value="1" {{ request('ac') ? 'checked' : '' }}>
                        ❄️ Air Conditioning
                    </label>
                    <label class="d-flex align-items-center gap-2" style="font-size:13px;cursor:pointer;">
                        <input type="checkbox" name="parking" value="1" {{ request('parking') ? 'checked' : '' }}>
                        🅿️ Parking
                    </label>
                </div>
                @if(request()->anyFilled(['city','area','category','venue_type','guests','price_min','price_max','ac','parking']))
                <div class="col-md-2 col-6">
                    <a href="{{ route('venues.index') }}" class="btn btn-outline-secondary w-100 rounded-pill btn-sm">
                        <i class="bi bi-x-lg me-1"></i>Clear
                    </a>
                </div>
                @endif
            </div>
        </form>
    </div>
</div>

@if($venues->count() > 0)
<div class="row g-4">
    @foreach($venues as $venue)
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div style="height:200px;position:relative;overflow:hidden;">
                @include('partials.wishlist-button', ['model' => $venue, 'type' => 'venue', 'style' => 'floating', 'top' => '56px'])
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
                <div style="position:absolute;top:12px;right:12px;">
                    <span style="background:{{ $venue->venue_type == 'Outdoor' ? '#198754' : '#0d6efd' }};color:#fff;padding:4px 12px;
                                 border-radius:20px;font-size:11px;font-weight:700;">
                        <i class="bi bi-{{ $venue->venue_type == 'Outdoor' ? 'sun' : 'house' }} me-1"></i>{{ $venue->venue_type ?? 'Indoor' }}
                    </span>
                </div>
            </div>
            <div class="card-body p-4">
                <h6 class="fw-bold mb-2" style="font-size:16px;">{{ $venue->name }}</h6>
                <div style="font-size:13px;color:#888;margin-bottom:5px;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $venue->city }}{{ $venue->area ? ', ' . $venue->area : '' }}
                </div>
                <div style="font-size:13px;color:#888;margin-bottom:5px;">
                    <i class="bi bi-people-fill text-primary me-1"></i>
                    {{ $venue->min_capacity }}–{{ $venue->max_capacity }} Guests
                </div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning" style="font-size:12px;"></i>
                        <span style="font-size:13px;font-weight:600;">{{ $venue->average_rating ?: 'New' }}</span>
                        <span class="text-muted" style="font-size:11px;">({{ $venue->reviews_count }})</span>
                    </div>
                    @include('partials.compare-checkbox', ['type' => 'venue', 'id' => $venue->id, 'name' => $venue->name])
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
@else
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:rgba(13,110,253,0.1);
                border-radius:25px;display:flex;align-items:center;
                justify-content:center;margin:0 auto 20px;">
        <i class="bi bi-building" style="font-size:45px;color:#0d6efd;"></i>
    </div>
    <h5 class="fw-bold">No venues found</h5>
    <p class="text-muted">Be the first to list a venue!</p>
</div>
@endif

@include('partials.compare-bar', ['type' => 'venue', 'compareRoute' => route('venues.compare')])

@endsection