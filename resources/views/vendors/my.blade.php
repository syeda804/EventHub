@extends('layouts.app')
@section('title', 'My Vendor Profiles')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h4 class="fw-bold mb-1">My Vendor Profiles</h4>
        <p class="text-muted mb-0">Manage your vendor listings</p>
    </div>
    <a href="{{ route('vendors.create') }}"
       style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;
              padding:10px 25px;border-radius:50px;text-decoration:none;font-size:14px;font-weight:600;">
        <i class="bi bi-plus-circle me-2"></i>Add New
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

@if($vendors->count() > 0)
<div class="row g-4">
    @foreach($vendors as $vendor)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius:20px;overflow:hidden;">
            <div style="height:160px;position:relative;overflow:hidden;">
                @if($vendor->portfolio_image)
                    <img src="{{ asset('storage/' . $vendor->portfolio_image) }}"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;background:linear-gradient(135deg,#1a1a2e,#e94560);
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-shop" style="font-size:40px;color:rgba(255,255,255,0.3);"></i>
                    </div>
                @endif
                <div style="position:absolute;top:10px;right:10px;">
                    @if($vendor->status == 'approved')
                        <span style="background:rgba(25,135,84,0.9);color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">✓ Approved</span>
                    @elseif($vendor->status == 'pending')
                        <span style="background:rgba(255,193,7,0.9);color:#000;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">⏳ Pending</span>
                    @else
                        <span style="background:rgba(220,53,69,0.9);color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">✗ Rejected</span>
                    @endif
                </div>
            </div>
            <div class="card-body p-4">
                <h6 class="fw-bold mb-1">{{ $vendor->business_name }}</h6>
                <span style="background:rgba(233,69,96,0.1);color:#e94560;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                    {{ $vendor->category }}
                </span>
                <div style="font-size:13px;color:#888;margin-top:10px;margin-bottom:15px;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $vendor->location }}
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('vendors.show', $vendor) }}"
                       style="flex:1;background:#0d6efd;color:#fff;border:none;
                              padding:9px;border-radius:10px;font-size:12px;font-weight:700;
                              text-align:center;text-decoration:none;">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    <a href="{{ route('vendors.edit', $vendor) }}"
                       style="flex:1;background:linear-gradient(135deg,#e94560,#f97316);color:#fff;border:none;
                              padding:9px;border-radius:10px;font-size:12px;font-weight:700;
                              text-align:center;text-decoration:none;">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form action="{{ route('vendors.destroy', $vendor) }}" method="POST"
                          onsubmit="return confirm('Delete this vendor?')">
                        @csrf @method('DELETE')
                        <button style="background:#dc3545;color:#fff;border:none;
                                       padding:9px 14px;border-radius:10px;font-size:12px;cursor:pointer;">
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
    <i class="bi bi-shop" style="font-size:50px;color:#dee2e6;"></i>
    <h5 class="mt-3 fw-bold">No vendor profiles yet</h5>
    <a href="{{ route('vendors.create') }}"
       style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;
              padding:12px 30px;border-radius:50px;text-decoration:none;
              font-weight:600;display:inline-block;margin-top:15px;">
        Register as Vendor
    </a>
</div>
@endif

@endsection