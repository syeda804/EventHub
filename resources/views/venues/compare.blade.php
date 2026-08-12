@extends('layouts.app')
@section('title', 'Compare Venues')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">⚖️ Compare Venues</h4>
        <p class="text-muted mb-0">Side-by-side comparison to help you decide</p>
    </div>
    <a href="{{ route('venues.index') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Venues
    </a>
</div>

@if($venues->count() < 2)
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:rgba(13,110,253,0.1);
                border-radius:25px;display:flex;align-items:center;
                justify-content:center;margin:0 auto 20px;">
        <i class="bi bi-clipboard-x" style="font-size:45px;color:#0d6efd;"></i>
    </div>
    <h5 class="fw-bold">Not enough venues selected</h5>
    <p class="text-muted mb-3">Go back and select at least 2 venues using the "Compare" checkbox.</p>
    <a href="{{ route('venues.index') }}" class="btn btn-outline-primary rounded-pill">Browse Venues</a>
</div>
@else

@php
    $amenityList = $venues->pluck('amenities')->flatten()->unique()->filter()->values();
@endphp

<div class="table-responsive">
<table class="table" style="border-collapse:separate;border-spacing:0 12px;">
    <tbody>
        {{-- Image + Name row --}}
        <tr>
            <td style="width:180px;border:none;"></td>
            @foreach($venues as $venue)
            <td class="text-center" style="border:none;">
                <div style="height:140px;border-radius:16px;overflow:hidden;margin-bottom:10px;">
                    @if($venue->image)
                        <img src="{{ asset('storage/' . $venue->image) }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a1a2e,#0d6efd);
                                    display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-building" style="font-size:36px;color:rgba(255,255,255,0.3);"></i>
                        </div>
                    @endif
                </div>
                <h6 class="fw-bold mb-0">{{ $venue->name }}</h6>
                <a href="{{ route('venues.show', $venue) }}" class="small" style="color:#e94560;">View Details →</a>
            </td>
            @endforeach
        </tr>

        @php
            $rows = [
                ['label' => '📍 City',        'render' => fn($v) => $v->city . ($v->area ? ', ' . $v->area : '')],
                ['label' => '🏷️ Category',    'render' => fn($v) => $v->category],
                ['label' => '🏠 Type',         'render' => fn($v) => $v->venue_type],
                ['label' => '👥 Capacity',     'render' => fn($v) => $v->min_capacity . '–' . $v->max_capacity . ' guests'],
                ['label' => '💰 Price / Day',  'render' => fn($v) => 'Rs. ' . number_format($v->price_per_day, 0)],
                ['label' => '⭐ Rating',       'render' => fn($v) => ($v->average_rating ?: 'New') . ' (' . $v->reviews_count . ' reviews)'],
            ];
        @endphp

        @foreach($rows as $i => $row)
        <tr style="background:{{ $i % 2 == 0 ? '#fff' : '#f8f9fa' }};">
            <td class="fw-semibold" style="border:none;padding:14px 20px;border-radius:12px 0 0 12px;font-size:13px;color:#666;">
                {{ $row['label'] }}
            </td>
            @foreach($venues as $venue)
            <td class="text-center" style="border:none;padding:14px;font-size:14px;font-weight:600;">
                {{ ($row['render'])($venue) }}
            </td>
            @endforeach
        </tr>
        @endforeach

        {{-- Amenities --}}
        @foreach($amenityList as $amenity)
        <tr style="background:{{ $loop->index % 2 == 0 ? '#fff' : '#f8f9fa' }};">
            <td class="fw-semibold" style="border:none;padding:14px 20px;border-radius:12px 0 0 12px;font-size:13px;color:#666;">
                {{ $amenity }}
            </td>
            @foreach($venues as $venue)
            <td class="text-center" style="border:none;padding:14px;">
                @if(in_array($amenity, $venue->amenities ?? []))
                    <i class="bi bi-check-circle-fill text-success" style="font-size:18px;"></i>
                @else
                    <i class="bi bi-x-circle text-muted" style="font-size:18px;opacity:0.4;"></i>
                @endif
            </td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endif

@endsection
