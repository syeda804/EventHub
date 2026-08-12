@extends('layouts.app')
@section('title', 'Manage Events')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Manage Events</h4>
        <p class="text-muted mb-0">Approve, reject and manage all events</p>
    </div>
    <a href="{{ route('admin.dashboard') }}"
       style="background:#f8f9fa;color:#333;border:2px solid #eee;
              padding:10px 20px;border-radius:50px;text-decoration:none;
              font-size:14px;font-weight:600;">
        <i class="bi bi-arrow-left me-2"></i>Dashboard
    </a>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-primary">{{ $events->count() }}</div>
            <div class="text-muted small">Total Events</div>
            <div style="height:3px;background:linear-gradient(135deg,#0d6efd,#6610f2);
                        margin:-12px -12px -12px;border-radius:0 0 16px 16px;margin-top:10px;"></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-warning">
                {{ $events->where('status','pending')->count() }}
            </div>
            <div class="text-muted small">Pending</div>
            <div style="height:3px;background:linear-gradient(135deg,#ffc107,#fd7e14);
                        margin-top:10px;"></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-success">
                {{ $events->where('status','approved')->count() }}
            </div>
            <div class="text-muted small">Approved</div>
            <div style="height:3px;background:linear-gradient(135deg,#198754,#20c997);
                        margin-top:10px;"></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-danger">
                {{ $events->where('status','rejected')->count() }}
            </div>
            <div class="text-muted small">Rejected</div>
            <div style="height:3px;background:linear-gradient(135deg,#e94560,#f97316);
                        margin-top:10px;"></div>
        </div>
    </div>
</div>

{{-- Events Table --}}
<div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
    <div class="card-header border-0 p-4" style="background:#fff;">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text border-0 bg-light">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control border-0 bg-light"
                           placeholder="Search events..." onkeyup="filterTable()">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 bg-light" id="statusFilter" onchange="filterTable()">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0" id="eventsTable">
            <thead style="background:#f8f9fa;">
                <tr>
                    <th class="px-4 py-3 text-muted small fw-semibold">#</th>
                    <th class="py-3 text-muted small fw-semibold">Event</th>
                    <th class="py-3 text-muted small fw-semibold">Organizer</th>
                    <th class="py-3 text-muted small fw-semibold">Date</th>
                    <th class="py-3 text-muted small fw-semibold">Category</th>
                    <th class="py-3 text-muted small fw-semibold">City</th> 
                    <th class="py-3 text-muted small fw-semibold">Price</th>
                    <th class="py-3 text-muted small fw-semibold">Status</th>
                    <th class="py-3 text-muted small fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                <tr style="border-bottom:1px solid #f5f5f5;" class="event-row"
                    data-status="{{ $event->status }}"
                    data-title="{{ strtolower($event->title) }}">
                    <td class="px-4 py-3 text-muted small">{{ $loop->iteration }}</td>
                    <td class="py-3">
                        <div class="d-flex align-items-center gap-3">
                            @if($event->banner_image)
                                <img src="{{ asset('storage/' . $event->banner_image) }}"
                                     style="width:45px;height:45px;border-radius:10px;object-fit:cover;">
                            @else
                                <div style="width:45px;height:45px;border-radius:10px;
                                            background:linear-gradient(135deg,#1a1a2e,#e94560);
                                            display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-calendar-event text-white small"></i>
                                </div>
                            @endif
                            <div>
                                <div class="fw-semibold" style="font-size:14px;">{{ $event->title }}</div>
                                <div class="text-muted" style="font-size:12px;">
                                    {{ $event->capacity }} seats
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;
                                        background:linear-gradient(135deg,#e94560,#f97316);
                                        border-radius:8px;display:flex;align-items:center;
                                        justify-content:center;color:#fff;font-weight:700;
                                        font-size:13px;flex-shrink:0;">
                                {{ strtoupper(substr($event->organizer->name, 0, 1)) }}
                            </div>
                            <span style="font-size:14px;">{{ $event->organizer->name }}</span>
                        </div>
                    </td>
                    <td class="py-3 text-muted" style="font-size:13px;">
                        {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                    </td>
                    <td class="py-3">
                        <span style="background:rgba(13,202,240,0.1);color:#0dcaf0;
                                     padding:4px 12px;border-radius:20px;
                                     font-size:11px;font-weight:700;">
                            {{ $event->category }}
                        </span>
                    </td>
                    <td class="py-3" style="font-size:13px;">
    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
    @php
        $venue = $event->venue;
        $city = 'N/A';
        if(str_contains(strtolower($venue), 'karachi')) $city = 'Karachi';
        elseif(str_contains(strtolower($venue), 'lahore')) $city = 'Lahore';
        elseif(str_contains(strtolower($venue), 'islamabad')) $city = 'Islamabad';
        elseif(str_contains(strtolower($venue), 'rawalpindi')) $city = 'Rawalpindi';
        elseif(str_contains(strtolower($venue), 'peshawar')) $city = 'Peshawar';
        elseif(str_contains(strtolower($venue), 'quetta')) $city = 'Quetta';
        else $city = explode(',', $venue)[count(explode(',', $venue))-1] ?? $venue;
    @endphp
    {{ trim($city) }}
</td>
                    <td class="py-3">
                        @if($event->ticket_price == 0)
                            <span style="color:#22c55e;font-weight:700;font-size:13px;">Free</span>
                        @else
                            <span style="font-weight:700;font-size:13px;">
                                Rs. {{ number_format($event->ticket_price, 0) }}
                            </span>
                        @endif
                    </td>
                    <td class="py-3">
                        @if($event->status == 'pending')
                            <span style="background:rgba(255,193,7,0.1);color:#ffc107;
                                         border:1px solid rgba(255,193,7,0.3);
                                         padding:4px 12px;border-radius:20px;
                                         font-size:11px;font-weight:700;">
                                ⏳ Pending
                            </span>
                        @elseif($event->status == 'approved')
                            <span style="background:rgba(25,135,84,0.1);color:#198754;
                                         border:1px solid rgba(25,135,84,0.3);
                                         padding:4px 12px;border-radius:20px;
                                         font-size:11px;font-weight:700;">
                                ✓ Approved
                            </span>
                        @elseif($event->status == 'rejected')
                            <span style="background:rgba(220,53,69,0.1);color:#dc3545;
                                         border:1px solid rgba(220,53,69,0.3);
                                         padding:4px 12px;border-radius:20px;
                                         font-size:11px;font-weight:700;">
                                ✗ Rejected
                            </span>
                        @else
                            <span style="background:rgba(108,117,125,0.1);color:#6c757d;
                                         padding:4px 12px;border-radius:20px;
                                         font-size:11px;font-weight:700;">
                                Cancelled
                            </span>
                        @endif
                    </td>
                    <td class="py-3">
                        <div class="d-flex gap-2">
                            @if($event->status == 'pending')
                                <form action="{{ route('admin.events.approve', $event) }}" method="POST">
                                    @csrf
                                    <button style="background:rgba(25,135,84,0.1);color:#198754;
                                                   border:1px solid rgba(25,135,84,0.3);
                                                   padding:7px 14px;border-radius:8px;
                                                   font-size:12px;font-weight:700;cursor:pointer;
                                                   transition:all 0.3s;"
                                            onmouseover="this.style.background='#198754';this.style.color='#fff'"
                                            onmouseout="this.style.background='rgba(25,135,84,0.1)';this.style.color='#198754'">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.events.reject', $event) }}" method="POST">
                                    @csrf
                                    <button style="background:rgba(220,53,69,0.1);color:#dc3545;
                                                   border:1px solid rgba(220,53,69,0.3);
                                                   padding:7px 14px;border-radius:8px;
                                                   font-size:12px;font-weight:700;cursor:pointer;
                                                   transition:all 0.3s;"
                                            onmouseover="this.style.background='#dc3545';this.style.color='#fff'"
                                            onmouseout="this.style.background='rgba(220,53,69,0.1)';this.style.color='#dc3545'">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                            @elseif($event->status == 'approved')
                                <form action="{{ route('admin.events.reject', $event) }}" method="POST">
                                    @csrf
                                    <button style="background:rgba(220,53,69,0.1);color:#dc3545;
                                                   border:1px solid rgba(220,53,69,0.3);
                                                   padding:7px 16px;border-radius:8px;
                                                   font-size:12px;font-weight:700;cursor:pointer;"
                                            onmouseover="this.style.background='#dc3545';this.style.color='#fff'"
                                            onmouseout="this.style.background='rgba(220,53,69,0.1)';this.style.color='#dc3545'">
                                        Reject
                                    </button>
                                </form>
                            @elseif($event->status == 'rejected')
                                <form action="{{ route('admin.events.approve', $event) }}" method="POST">
                                    @csrf
                                    <button style="background:rgba(25,135,84,0.1);color:#198754;
                                                   border:1px solid rgba(25,135,84,0.3);
                                                   padding:7px 16px;border-radius:8px;
                                                   font-size:12px;font-weight:700;cursor:pointer;"
                                            onmouseover="this.style.background='#198754';this.style.color='#fff'"
                                            onmouseout="this.style.background='rgba(25,135,84,0.1)';this.style.color='#198754'">
                                        Approve
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
function filterTable() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const status = document.getElementById('statusFilter').value.toLowerCase();
    document.querySelectorAll('.event-row').forEach(row => {
        const title = row.dataset.title;
        const st    = row.dataset.status;
        const matchSearch = title.includes(search);
        const matchStatus = !status || st === status;
        row.style.display = matchSearch && matchStatus ? '' : 'none';
    });
}
</script>
@endpush

@endsection