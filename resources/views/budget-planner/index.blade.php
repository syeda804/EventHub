@extends('layouts.app')
@section('title', 'Budget Planner')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">💰 Budget Planner</h4>
    <p class="text-muted mb-0">Enter your budget & guest count — we'll split it smartly for you</p>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:20px;">
    <div class="card-body p-4">
        <form action="{{ route('budget.calculate') }}" method="POST">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-uppercase" style="color:#888;font-size:12px;">Total Budget (Rs.)</label>
                    <input type="number" name="budget" class="form-control" required min="1000"
                           placeholder="e.g. 500000"
                           value="{{ $result['budget'] ?? old('budget') }}"
                           style="border:2px solid #eee;border-radius:12px;padding:13px 16px;">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-uppercase" style="color:#888;font-size:12px;">Expected Guests</label>
                    <input type="number" name="guests" class="form-control" required min="1"
                           placeholder="e.g. 300"
                           value="{{ $result['guests'] ?? old('guests') }}"
                           style="border:2px solid #eee;border-radius:12px;padding:13px 16px;">
                </div>
                <div class="col-md-4">
                    <button type="submit"
                            style="width:100%;background:linear-gradient(135deg,#e94560,#f97316);
                                   color:#fff;border:none;padding:14px;border-radius:12px;
                                   font-size:14px;font-weight:700;">
                        <i class="bi bi-calculator me-2"></i>Calculate Budget
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if($result)

    {{-- Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
                <div class="fs-4 fw-bold" style="color:#e94560;">Rs. {{ number_format($result['budget'], 0) }}</div>
                <div class="text-muted small">Total Budget</div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
                <div class="fs-4 fw-bold text-primary">{{ $result['guests'] }}</div>
                <div class="text-muted small">Guests</div>
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;">
                <div class="fs-4 fw-bold text-success">Rs. {{ number_format($result['perGuest'], 0) }}</div>
                <div class="text-muted small">Per Guest</div>
            </div>
        </div>
    </div>

    {{-- Breakdown --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-4" style="font-size:16px;">📊 Budget Breakdown</h6>
            @foreach($result['breakdown'] as $item)
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:32px;height:32px;border-radius:10px;
                                    background:{{ $item['color'] }}22;
                                    display:flex;align-items:center;justify-content:center;">
                            <i class="bi {{ $item['icon'] }}" style="color:{{ $item['color'] }};font-size:14px;"></i>
                        </div>
                        <span class="fw-semibold" style="font-size:14px;">{{ $item['label'] }}</span>
                        <span class="text-muted small">({{ $item['percent'] }}%)</span>
                    </div>
                    <span class="fw-bold" style="font-size:14px;color:{{ $item['color'] }};">
                        Rs. {{ number_format($item['amount'], 0) }}
                    </span>
                </div>
                <div style="background:#f0f0f0;border-radius:10px;height:8px;overflow:hidden;">
                    <div style="width:{{ $item['percent'] }}%;height:100%;background:{{ $item['color'] }};"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Suggestions --}}
    @if($result['suggestedVenues']->isNotEmpty())
    <h6 class="fw-bold mb-3">🏢 Venues Within Your Budget</h6>
    <div class="row g-4 mb-4">
        @foreach($result['suggestedVenues'] as $venue)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-3" style="border-radius:16px;">
                <h6 class="fw-bold mb-1" style="font-size:14px;">{{ $venue->name }}</h6>
                <div class="text-muted small mb-2">{{ $venue->city }} · Up to {{ $venue->max_capacity }} guests</div>
                <div class="fw-bold" style="color:#e94560;">Rs. {{ number_format($venue->price_per_day, 0) }}/day</div>
                <a href="{{ route('venues.show', $venue) }}" class="btn btn-sm btn-outline-danger rounded-pill mt-2">View</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    @if($result['suggestedCatering']->isNotEmpty() || $result['suggestedDecor']->isNotEmpty())
    <h6 class="fw-bold mb-3">🎪 Vendors Within Your Budget</h6>
    <div class="row g-4 mb-4">
        @foreach($result['suggestedCatering']->merge($result['suggestedDecor']) as $vendor)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-3" style="border-radius:16px;">
                <span style="background:rgba(233,69,96,0.1);color:#e94560;padding:3px 10px;
                             border-radius:12px;font-size:11px;font-weight:700;width:fit-content;">
                    {{ $vendor->category }}
                </span>
                <h6 class="fw-bold mt-2 mb-1" style="font-size:14px;">{{ $vendor->business_name }}</h6>
                <div class="fw-bold" style="color:#e94560;">Rs. {{ number_format($vendor->price_from, 0) }} onwards</div>
                <a href="{{ route('vendors.show', $vendor) }}" class="btn btn-sm btn-outline-danger rounded-pill mt-2">View</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    @if($result['suggestedVenues']->isEmpty() && $result['suggestedCatering']->isEmpty() && $result['suggestedDecor']->isEmpty())
    <div class="alert alert-warning border-0 rounded-3">
        <i class="bi bi-info-circle me-2"></i>
        No exact matches found within this budget yet — try the <a href="{{ route('ai.planner') }}">AI Planner</a> for more flexible suggestions, or adjust your budget.
    </div>
    @endif

@endif

@endsection
