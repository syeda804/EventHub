@extends('layouts.app')
@section('title', 'My Venues')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h4 class="fw-bold mb-1">My Venues</h4>
        <p class="text-muted mb-0">Manage your venue listings</p>
    </div>
    <a href="{{ route('venues.create') }}"
       style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;
              padding:10px 25px;border-radius:50px;text-decoration:none;font-size:14px;font-weight:600;">
        <i class="bi bi-plus-circle me-2"></i>Add New Venue
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

@if($venues->count() > 0)
<div class="row g-4">
    @foreach($venues as $venue)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:20px;overflow:hidden;">
            <div style="height:160px;position:relative;overflow:hidden;">
                @if($venue->image)
                    <img src="{{ asset('storage/' . $venue->image) }}"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a1a2e,#0d6efd);
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-building" style="font-size:40px;color:rgba(255,255,255,0.3);"></i>
                    </div>
                @endif
                <div style="position:absolute;top:10px;right:10px;">
                    @if($venue->status == 'approved')
                        <span style="background:rgba(25,135,84,0.9);color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">✓ Approved</span>
                    @elseif($venue->status == 'pending')
                        <span style="background:rgba(255,193,7,0.9);color:#000;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">⏳ Pending</span>
                    @else
                        <span style="background:rgba(220,53,69,0.9);color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">✗ Rejected</span>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <span style="background:rgba(13,110,253,0.1);color:#0d6efd;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                    {{ $venue->category }}
                </span>
                <h6 class="fw-bold mt-2 mb-1">{{ $venue->name }}</h6>
                <div style="font-size:13px;color:#888;margin-bottom:3px;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $venue->city }}
                </div>
                <div style="font-size:13px;color:#888;margin-bottom:3px;">
                    <i class="bi bi-people-fill text-primary me-1"></i>
                    {{ $venue->min_capacity }}–{{ $venue->max_capacity }} Guests
                </div>
                <div style="font-size:15px;font-weight:800;color:#e94560;margin-bottom:15px;">
                    Rs. {{ number_format($venue->price_per_day, 0) }}/day
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('venues.show', $venue) }}"
                       style="flex:1;background:#0d6efd;color:#fff;border:none;
                              padding:9px;border-radius:10px;font-size:12px;font-weight:700;
                              text-align:center;text-decoration:none;">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    <a href="{{ route('venues.edit', $venue) }}"
                       style="flex:1;background:linear-gradient(135deg,#e94560,#f97316);color:#fff;border:none;
                              padding:9px;border-radius:10px;font-size:12px;font-weight:700;
                              text-align:center;text-decoration:none;">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form action="{{ route('venues.destroy', $venue) }}" method="POST"
                          onsubmit="return confirm('Delete this venue?')">
                        @csrf @method('DELETE')
                        <button style="background:#dc3545;color:#fff;
                                       border:none;
                                       padding:9px 14px;border-radius:10px;
                                       font-size:12px;cursor:pointer;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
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
    <h5 class="fw-bold">No venues yet!</h5>
    <p class="text-muted">List your first venue to start getting bookings</p>
    <a href="{{ route('venues.create') }}"
       style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;
              padding:12px 30px;border-radius:50px;text-decoration:none;
              font-weight:600;display:inline-block;margin-top:10px;">
        <i class="bi bi-plus-circle me-2"></i>Add Venue
    </a>
</div>
@endif

@endsection