@extends('layouts.app')
@section('title', 'Manage Vendors')

@section('content')

<div class="mb-4" style="background:linear-gradient(135deg,#1a1a2e,#16213e);
     border-radius:20px;padding:25px 30px;">
    <h3 style="color:#fff;font-weight:900;margin-bottom:5px;font-size:24px;">
        <i class="bi bi-shop me-2"></i>Manage Vendors
    </h3>
    <p style="color:rgba(255,255,255,0.45);margin:0;font-size:14px;">
        Review and approve vendor registrations
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

<div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:#f8f9fa;">
                <tr>
                    <th class="px-4 py-3 text-muted small fw-semibold text-nowrap">Business</th>
                    <th class="py-3 text-muted small fw-semibold text-nowrap">Owner</th>
                    <th class="py-3 text-muted small fw-semibold text-nowrap">Category</th>
                    <th class="py-3 text-muted small fw-semibold text-nowrap">Location</th>
                    <th class="py-3 text-muted small fw-semibold text-nowrap">Price From</th>
                    <th class="py-3 text-muted small fw-semibold text-nowrap">Status</th>
                    <th class="py-3 text-muted small fw-semibold text-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vendors as $vendor)
                <tr style="border-bottom:1px solid #f5f5f5;">
                    <td class="px-4 py-3 fw-semibold text-nowrap" style="font-size:14px;">
                        {{ $vendor->business_name }}
                    </td>
                    <td class="py-3 text-nowrap" style="font-size:14px;">
                        {{ $vendor->user->name ?? '—' }}
                    </td>
                    <td class="py-3">
                        <span style="background:rgba(13,202,240,0.1);color:#0dcaf0;
                                     padding:4px 14px;border-radius:20px;
                                     font-size:11px;font-weight:700;white-space:nowrap;">
                            {{ $vendor->category }}
                        </span>
                    </td>
                    <td class="py-3 text-muted text-nowrap" style="font-size:13px;">
                        {{ $vendor->location }}
                    </td>
                    <td class="py-3 text-nowrap" style="font-size:13px;">
                        Rs. {{ number_format($vendor->price_from, 0) }}
                    </td>
                    <td class="py-3">
                        @if($vendor->status === 'pending')
                            <span style="background:rgba(255,193,7,0.15);color:#ffc107;
                                         padding:4px 14px;border-radius:20px;
                                         font-size:11px;font-weight:700;white-space:nowrap;">
                                ⏳ Pending
                            </span>
                        @elseif($vendor->status === 'approved')
                            <span style="background:rgba(25,135,84,0.15);color:#198754;
                                         padding:4px 14px;border-radius:20px;
                                         font-size:11px;font-weight:700;white-space:nowrap;">
                                ✓ Approved
                            </span>
                        @else
                            <span style="background:rgba(220,53,69,0.15);color:#dc3545;
                                         padding:4px 14px;border-radius:20px;
                                         font-size:11px;font-weight:700;white-space:nowrap;">
                                ✕ Rejected
                            </span>
                        @endif
                    </td>
                    <td class="py-3">
                        @if($vendor->status === 'pending')
                        <div class="d-flex gap-2 pending-actions">
                            <form action="{{ route('admin.vendors.approve', $vendor) }}" method="POST">
                                @csrf
                                <button style="background:rgba(25,135,84,0.1);color:#198754;
                                               border:1px solid rgba(25,135,84,0.3);
                                               padding:8px 18px;border-radius:8px;
                                               font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap;">
                                    <i class="bi bi-check-lg me-1"></i>Approve
                                </button>
                            </form>
                            <form action="{{ route('admin.vendors.reject', $vendor) }}" method="POST">
                                @csrf
                                <button style="background:rgba(220,53,69,0.1);color:#dc3545;
                                               border:1px solid rgba(220,53,69,0.3);
                                               padding:8px 18px;border-radius:8px;
                                               font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap;">
                                    <i class="bi bi-x-lg me-1"></i>Reject
                                </button>
                            </form>
                        </div>
                        @else
                            <span class="text-muted small">No action needed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">No vendors registered yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
@media (max-width: 767.98px) {
    .pending-actions { flex-direction: column; }
    .pending-actions form { width: 100%; }
    .pending-actions button { width: 100%; }
}
</style>

@endsection