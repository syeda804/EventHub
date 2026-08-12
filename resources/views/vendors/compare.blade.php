@extends('layouts.app')
@section('title', 'Compare Vendors')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">⚖️ Compare Vendors</h4>
        <p class="text-muted mb-0">Side-by-side comparison to help you decide</p>
    </div>
    <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Vendors
    </a>
</div>

@if($vendors->count() < 2)
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:rgba(233,69,96,0.1);
                border-radius:25px;display:flex;align-items:center;
                justify-content:center;margin:0 auto 20px;">
        <i class="bi bi-clipboard-x" style="font-size:45px;color:#e94560;"></i>
    </div>
    <h5 class="fw-bold">Not enough vendors selected</h5>
    <p class="text-muted mb-3">Go back and select at least 2 vendors using the "Compare" checkbox.</p>
    <a href="{{ route('vendors.index') }}" class="btn btn-outline-danger rounded-pill">Browse Vendors</a>
</div>
@else

<div class="table-responsive">
<table class="table" style="border-collapse:separate;border-spacing:0 12px;">
    <tbody>
        {{-- Image + Name row --}}
        <tr>
            <td style="width:180px;border:none;"></td>
            @foreach($vendors as $vendor)
            <td class="text-center" style="border:none;">
                <div style="height:140px;border-radius:16px;overflow:hidden;margin-bottom:10px;">
                    @if($vendor->portfolio_image)
                        <img src="{{ asset('storage/' . $vendor->portfolio_image) }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a1a2e,#e94560);
                                    display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-shop" style="font-size:36px;color:rgba(255,255,255,0.3);"></i>
                        </div>
                    @endif
                </div>
                <h6 class="fw-bold mb-1">{{ $vendor->business_name }}</h6>
                @if(count($vendor->badges) > 0)
                <div class="d-flex flex-wrap gap-1 justify-content-center mb-1">
                    @foreach($vendor->badges as $badge)
                    <span style="background:{{ $badge['color'] }}15;color:{{ $badge['color'] }};
                                 padding:1px 8px;border-radius:10px;font-size:9.5px;font-weight:700;">
                        <i class="bi {{ $badge['icon'] }}"></i> {{ $badge['label'] }}
                    </span>
                    @endforeach
                </div>
                @endif
                <a href="{{ route('vendors.show', $vendor) }}" class="small" style="color:#e94560;">View Details →</a>
            </td>
            @endforeach
        </tr>

        @php
            $rows = [
                ['label' => '🏷️ Category',    'render' => fn($v) => $v->category],
                ['label' => '📍 Location',     'render' => fn($v) => $v->city . ($v->area ? ', ' . $v->area : '')],
                ['label' => '💰 Starting From','render' => fn($v) => 'Rs. ' . number_format($v->price_from, 0)],
                ['label' => '⭐ Rating',       'render' => fn($v) => ($v->average_rating ?: 'New') . ' (' . $v->reviews_count . ' reviews)'],
                ['label' => '🎉 Events Done',  'render' => fn($v) => $v->events_completed],
                ['label' => '📞 Phone',        'render' => fn($v) => $v->phone],
            ];
        @endphp

        @foreach($rows as $i => $row)
        <tr style="background:{{ $i % 2 == 0 ? '#fff' : '#f8f9fa' }};">
            <td class="fw-semibold" style="border:none;padding:14px 20px;border-radius:12px 0 0 12px;font-size:13px;color:#666;">
                {{ $row['label'] }}
            </td>
            @foreach($vendors as $vendor)
            <td class="text-center" style="border:none;padding:14px;font-size:14px;font-weight:600;">
                {{ ($row['render'])($vendor) }}
            </td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endif

@endsection
