@extends('layouts.app')
@section('title', 'Vendor Detail')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('vendors.index') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0">Vendor Detail</h4>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
            @if($vendor->portfolio_image)
    <div style="width:100%;height:300px;position:relative;overflow:hidden;background:#000;">
        <img src="{{ asset('storage/' . $vendor->portfolio_image) }}"
             style="position:absolute;top:0;left:0;width:100%;height:100%;
                    object-fit:cover;filter:blur(20px) brightness(0.6);transform:scale(1.1);">
        <img src="{{ asset('storage/' . $vendor->portfolio_image) }}"
             style="position:relative;width:100%;height:100%;object-fit:contain;">
    </div>
@else
    <div style="width:100%;height:250px;background:linear-gradient(135deg,#1a1a2e,#e94560);
                display:flex;align-items:center;justify-content:center;">
        <i class="bi bi-shop" style="font-size:70px;color:rgba(255,255,255,0.2);"></i>
    </div>
@endif
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                    <div>
                        <span style="background:rgba(233,69,96,0.1);color:#e94560;
                                     padding:4px 14px;border-radius:20px;font-size:12px;font-weight:700;">
                            {{ $vendor->category }}
                        </span>
                        <h4 class="fw-bold mt-2 mb-1">{{ $vendor->business_name }}</h4>
                        @if(count($vendor->badges) > 0)
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            @foreach($vendor->badges as $badge)
                            <span style="background:{{ $badge['color'] }}15;color:{{ $badge['color'] }};
                                         padding:3px 12px;border-radius:14px;font-size:11px;font-weight:700;">
                                <i class="bi {{ $badge['icon'] }}"></i> {{ $badge['label'] }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-star-fill text-warning"></i>
                            <span class="fw-semibold">{{ $vendor->average_rating ?: 'New' }}</span>
                            <span class="text-muted small">({{ $vendor->reviews_count }} {{ Str::plural('review', $vendor->reviews_count) }} · {{ $vendor->events_completed }} events completed)</span>
                        </div>
                    </div>
                    @include('components.wishlist-button', ['model' => $vendor, 'type' => 'vendor'])
                </div>
                <p style="color:#555;line-height:1.9;font-size:15px;">{{ $vendor->description }}</p>
                <hr style="border-color:#f0f0f0;">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(233,69,96,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;">Location</div>
                                <div class="fw-semibold">{{ $vendor->location }}</div>
                                @if($vendor->city)
                                    <div class="small text-muted">{{ $vendor->city }}{{ $vendor->area ? ', ' . $vendor->area : '' }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:40px;height:40px;background:rgba(13,110,253,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-telephone-fill text-primary"></i>
                            </div>
                            <div>
                                <div style="font-size:11px;color:#999;">Phone</div>
                                <div class="fw-semibold">{{ $vendor->phone }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:25px;">
                <div style="font-size:13px;color:rgba(255,255,255,0.5);margin-bottom:5px;">Starting From</div>
                <div style="font-size:38px;font-weight:900;
                            background:linear-gradient(135deg,#e94560,#f97316);
                            -webkit-background-clip:text;-webkit-text-fill-color:transparent;">
                    Rs. {{ number_format($vendor->price_from, 0) }}
                </div>
            </div>
            <div class="p-4">
                <form action="{{ route('vendors.hire', $vendor) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Event Date *</label>
                        <input type="date" name="booking_date" id="bookingDate" class="form-control" required
                               min="{{ now()->addDay()->format('Y-m-d') }}"
                               style="border:2px solid #eee;border-radius:12px;padding:12px 16px;"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'"
                               onchange="checkVendorAvailability()">
                        <div id="availabilityStatus" class="small mt-2"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Your Budget (Rs.)</label>
                        <input type="number" name="price" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:12px 16px;"
                               value="{{ $vendor->price_from }}" min="{{ $vendor->price_from }}"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>
                    <button type="submit" id="hireBtn"
                            style="width:100%;background:linear-gradient(135deg,#e94560,#f97316);
                                   color:#fff;border:none;padding:14px;border-radius:12px;
                                   font-size:15px;font-weight:700;cursor:pointer;">
                        <i class="bi bi-check-circle me-2"></i>Hire Vendor
                    </button>
                    <div class="text-center mt-3" style="font-size:13px;color:#999;">
                        Or call directly: <strong>{{ $vendor->phone }}</strong>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function checkVendorAvailability() {
    const date = document.getElementById('bookingDate').value;
    const status = document.getElementById('availabilityStatus');
    const btn = document.getElementById('hireBtn');
    if (!date) return;

    status.innerHTML = '<span class="text-muted"><i class="bi bi-hourglass-split"></i> Checking availability...</span>';

    fetch(`{{ url('vendors/' . $vendor->id . '/check-availability') }}?date=${date}`)
        .then(res => res.json())
        .then(data => {
            if (data.available) {
                status.innerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill"></i> Available on this date</span>';
                btn.disabled = false;
            } else {
                status.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle-fill"></i> Already booked on this date</span>';
                btn.disabled = true;
            }
        })
        .catch(() => { status.innerHTML = ''; });
}
</script>
@endpush

@include('partials.reviews-section', ['model' => $vendor, 'type' => 'vendor'])

@endsection