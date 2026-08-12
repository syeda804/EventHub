@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')

{{-- Welcome Banner --}}
<div class="mb-4" style="background:linear-gradient(135deg,#1a1a2e,#16213e);
     border-radius:20px;padding:30px 35px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-30px;right:-30px;width:200px;height:200px;
                background:rgba(233,69,96,0.08);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-50px;right:150px;width:250px;height:250px;
                background:rgba(249,115,22,0.05);border-radius:50%;"></div>
    <div style="position:relative;z-index:2;" class="d-flex justify-content-between align-items-center">
        <div>
            <div style="font-size:13px;color:rgba(255,255,255,0.4);
                        text-transform:uppercase;letter-spacing:2px;margin-bottom:8px;">
                🛡️ Admin Panel
            </div>
            <h3 style="color:#fff;font-weight:900;margin-bottom:5px;font-size:28px;">
                Admin Dashboard
            </h3>
            <p style="color:rgba(255,255,255,0.45);margin:0;font-size:15px;">
                Welcome back, {{ auth()->user()->name }}! Here's your system overview.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.events') }}"
               style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);
                      color:#fff;padding:10px 20px;border-radius:50px;text-decoration:none;
                      font-size:13px;font-weight:600;transition:all 0.3s;"
               onmouseover="this.style.background='rgba(233,69,96,0.3)'"
               onmouseout="this.style.background='rgba(255,255,255,0.08)'">
                <i class="bi bi-calendar-event me-2"></i>Events
            </a>
            <a href="{{ route('admin.users') }}"
               style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);
                      color:#fff;padding:10px 20px;border-radius:50px;text-decoration:none;
                      font-size:13px;font-weight:600;transition:all 0.3s;"
               onmouseover="this.style.background='rgba(233,69,96,0.3)'"
               onmouseout="this.style.background='rgba(255,255,255,0.08)'">
                <i class="bi bi-people me-2"></i>Users
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

{{-- Stats Cards --}}
<div class="row g-4 mb-4">
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div class="card-body p-4">
                <div style="width:50px;height:50px;background:rgba(13,110,253,0.1);
                            border-radius:14px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-calendar-event text-primary fs-4"></i>
                </div>
                <div class="fs-2 fw-bold text-primary">{{ $stats['total_events'] }}</div>
                <div class="text-muted small mt-1">Total Events</div>
            </div>
            <div style="height:4px;background:linear-gradient(135deg,#0d6efd,#6610f2);"></div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div class="card-body p-4">
                <div style="width:50px;height:50px;background:rgba(255,193,7,0.1);
                            border-radius:14px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-clock text-warning fs-4"></i>
                </div>
                <div class="fs-2 fw-bold text-warning">{{ $stats['pending_events'] }}</div>
                <div class="text-muted small mt-1">Pending</div>
            </div>
            <div style="height:4px;background:linear-gradient(135deg,#ffc107,#fd7e14);"></div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div class="card-body p-4">
                <div style="width:50px;height:50px;background:rgba(13,202,240,0.1);
                            border-radius:14px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-people text-info fs-4"></i>
                </div>
                <div class="fs-2 fw-bold text-info">{{ $stats['total_users'] }}</div>
                <div class="text-muted small mt-1">Total Users</div>
            </div>
            <div style="height:4px;background:linear-gradient(135deg,#0dcaf0,#0d6efd);"></div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div class="card-body p-4">
                <div style="width:50px;height:50px;background:rgba(25,135,84,0.1);
                            border-radius:14px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-ticket text-success fs-4"></i>
                </div>
                <div class="fs-2 fw-bold text-success">{{ $stats['total_bookings'] }}</div>
                <div class="text-muted small mt-1">Bookings</div>
            </div>
            <div style="height:4px;background:linear-gradient(135deg,#198754,#20c997);"></div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div class="card-body p-4">
                <div style="width:50px;height:50px;background:rgba(233,69,96,0.1);
                            border-radius:14px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-currency-dollar text-danger fs-4"></i>
                </div>
                <div class="fs-2 fw-bold text-danger">
                    {{ number_format($stats['total_revenue'], 0) }}
                </div>
                <div class="text-muted small mt-1">Revenue (Rs.)</div>
            </div>
            <div style="height:4px;background:linear-gradient(135deg,#e94560,#f97316);"></div>
        </div>
    </div>
    <div class="col-md-2 col-6">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-5px)'"
             onmouseout="this.style.transform=''">
            <div class="card-body p-4">
                <div style="width:50px;height:50px;background:rgba(111,66,193,0.1);
                            border-radius:14px;display:flex;align-items:center;
                            justify-content:center;margin-bottom:15px;">
                    <i class="bi bi-person-check fs-4" style="color:#6f42c1;"></i>
                </div>
                <div class="fs-2 fw-bold" style="color:#6f42c1;">{{ $stats['attended'] }}</div>
                <div class="text-muted small mt-1">Attended</div>
            </div>
            <div style="height:4px;background:linear-gradient(135deg,#6f42c1,#d63384);"></div>
        </div>
    </div>
</div>

{{-- Charts Row 1 --}}
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h6 class="fw-bold mb-0" style="font-size:16px;">Monthly Bookings</h6>
                        <small class="text-muted">{{ date('Y') }} overview</small>
                    </div>
                    <span style="background:rgba(13,110,253,0.1);color:#0d6efd;
                                 padding:5px 15px;border-radius:20px;
                                 font-size:12px;font-weight:700;">
                        Total: {{ $stats['total_bookings'] }}
                    </span>
                </div>
                <canvas id="bookingsChart" height="90"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <div class="mb-4">
                    <h6 class="fw-bold mb-0" style="font-size:16px;">Bookings by Status</h6>
                    <small class="text-muted">Current distribution</small>
                </div>
                <canvas id="statusChart" height="190"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row 2 --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <div class="mb-4">
                    <h6 class="fw-bold mb-0" style="font-size:16px;">Monthly Revenue</h6>
                    <small class="text-muted">Rs. earned per month</small>
                </div>
                <canvas id="revenueChart" height="130"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <div class="mb-4">
                    <h6 class="fw-bold mb-0" style="font-size:16px;">Events by Category</h6>
                    <small class="text-muted">Category distribution</small>
                </div>
                <canvas id="categoryChart" height="130"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row 3: Top Vendors & Most Booked Venues --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <div class="mb-4">
                    <h6 class="fw-bold mb-0" style="font-size:16px;">🏆 Top Vendors</h6>
                    <small class="text-muted">By bookings received</small>
                </div>
                @if($topVendors->count() > 0)
                    <div style="position:relative;height:260px;">
                        <canvas id="topVendorsChart"></canvas>
                    </div>
                @else
                    <p class="text-muted text-center py-4 mb-0">No vendor bookings yet.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <div class="mb-4">
                    <h6 class="fw-bold mb-0" style="font-size:16px;">🏢 Most Booked Venues</h6>
                    <small class="text-muted">Booking share by venue</small>
                </div>
                @if($mostBookedVenues->count() > 0)
                    <div style="position:relative;height:260px;">
                        <canvas id="topVenuesChart"></canvas>
                    </div>
                @else
                    <p class="text-muted text-center py-4 mb-0">No venue bookings yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- City Stats --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:20px;">
    <div class="card-body p-4">
        <h6 class="fw-bold mb-4" style="font-size:16px;">
            📍 Events by City
        </h6>
        @foreach($eventsByCity as $city)
        @php
            $cityPercent = $stats['total_events'] > 0
                ? ($city->total / $stats['total_events']) * 100
                : 0;
        @endphp
        <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
                <span style="font-size:13px;font-weight:600;">{{ $city->venue }}</span>
                <span style="font-size:13px;color:#e94560;font-weight:700;">
                    {{ $city->total }} events
                </span>
            </div>
            <div style="background:#f0f0f0;border-radius:10px;height:8px;overflow:hidden;">
                <div style="width:{{ $cityPercent }}%;height:100%;
                            background:linear-gradient(135deg,#e94560,#f97316);
                            border-radius:10px;transition:width 1s ease;"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Pending Events --}}
@if($pendingEvents->count() > 0)
<div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
    <div class="card-header border-0 p-4"
         style="background:linear-gradient(135deg,rgba(255,193,7,0.08),rgba(253,126,20,0.04));">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-0" style="font-size:16px;">
                    <i class="bi bi-clock-history text-warning me-2"></i>Pending Approvals
                </h6>
                <small class="text-muted">
                    {{ $pendingEvents->count() }} events waiting for review
                </small>
            </div>
            <span style="background:rgba(255,193,7,0.15);color:#ffc107;
                         border:1px solid rgba(255,193,7,0.3);
                         padding:5px 16px;border-radius:20px;font-size:12px;font-weight:700;">
                ⏳ {{ $pendingEvents->count() }} Pending
            </span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:#f8f9fa;">
                <tr>
                    <th class="px-4 py-3 text-muted small fw-semibold">Event</th>
                    <th class="py-3 text-muted small fw-semibold">Organizer</th>
                    <th class="py-3 text-muted small fw-semibold">Date</th>
                    <th class="py-3 text-muted small fw-semibold">Category</th>
                    <th class="py-3 text-muted small fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingEvents as $event)
                <tr style="border-bottom:1px solid #f5f5f5;">
                    <td class="px-4 py-3 fw-semibold" style="font-size:14px;">
                        {{ $event->title }}
                    </td>
                    <td class="py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;
                                        background:linear-gradient(135deg,#e94560,#f97316);
                                        border-radius:8px;display:flex;align-items:center;
                                        justify-content:center;color:#fff;font-weight:700;
                                        font-size:13px;">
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
                                     padding:4px 14px;border-radius:20px;
                                     font-size:11px;font-weight:700;">
                            {{ $event->category }}
                        </span>
                    </td>
                    <td class="py-3">
                        <div class="d-flex gap-2">
                            <form action="{{ route('admin.events.approve', $event) }}" method="POST">
                                @csrf
                                <button style="background:rgba(25,135,84,0.1);color:#198754;
                                               border:1px solid rgba(25,135,84,0.3);
                                               padding:8px 18px;border-radius:8px;
                                               font-size:13px;font-weight:700;cursor:pointer;
                                               transition:all 0.3s;"
                                        onmouseover="this.style.background='#198754';this.style.color='#fff'"
                                        onmouseout="this.style.background='rgba(25,135,84,0.1)';this.style.color='#198754'">
                                    <i class="bi bi-check-lg me-1"></i>Approve
                                </button>
                            </form>
                            <form action="{{ route('admin.events.reject', $event) }}" method="POST">
                                @csrf
                                <button style="background:rgba(220,53,69,0.1);color:#dc3545;
                                               border:1px solid rgba(220,53,69,0.3);
                                               padding:8px 18px;border-radius:8px;
                                               font-size:13px;font-weight:700;cursor:pointer;
                                               transition:all 0.3s;"
                                        onmouseover="this.style.background='#dc3545';this.style.color='#fff'"
                                        onmouseout="this.style.background='rgba(220,53,69,0.1)';this.style.color='#dc3545'">
                                    <i class="bi bi-x-lg me-1"></i>Reject
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="card border-0 shadow-sm p-4" style="border-radius:20px;">
    <div class="text-center py-4">
        <div style="width:70px;height:70px;background:rgba(25,135,84,0.1);
                    border-radius:20px;display:flex;align-items:center;
                    justify-content:center;margin:0 auto 15px;">
            <i class="bi bi-check-circle text-success" style="font-size:32px;"></i>
        </div>
        <h6 class="fw-bold">All caught up!</h6>
        <p class="text-muted mb-0">No pending events to review.</p>
    </div>
</div>
@endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const months = @json($months);
    const bookingsData = @json($bookingsData);
    const revenueData = @json($revenueData);

    new Chart(document.getElementById('bookingsChart'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Bookings',
                data: bookingsData,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.08)',
                tension: 0.4, fill: true,
                pointBackgroundColor: '#0d6efd',
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f5f5f5' } },
                x: { grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [{
                label: 'Revenue (Rs.)',
                data: revenueData,
                backgroundColor: 'rgba(233,69,96,0.8)',
                borderRadius: 10, borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f5f5f5' } },
                x: { grid: { display: false } }
            }
        }
    });

    const statusData = @json($bookingsByStatus);
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusData.map(s => s.status.charAt(0).toUpperCase() + s.status.slice(1)),
            datasets: [{
                data: statusData.map(s => s.total),
                backgroundColor: ['#198754','#ffc107','#dc3545','#0d6efd'],
                borderWidth: 0, hoverOffset: 5,
            }]
        },
        options: {
            responsive: true, cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 15, usePointStyle: true }
                }
            }
        }
    });

    const categoryData = @json($eventsByCategory);
    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: categoryData.map(c => c.category),
            datasets: [{
                label: 'Events',
                data: categoryData.map(c => c.total),
                backgroundColor: ['#e94560','#0d6efd','#198754','#ffc107','#0dcaf0','#6f42c1','#fd7e14'],
                borderRadius: 10, borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f5f5f5' } },
                x: { grid: { display: false } }
            }
        }
    });

    const topVendorsData = @json($topVendors);
    if (topVendorsData.length > 0 && document.getElementById('topVendorsChart')) {
        new Chart(document.getElementById('topVendorsChart'), {
            type: 'bar',
            data: {
                labels: topVendorsData.map(v => v.business_name),
                datasets: [{
                    label: 'Bookings',
                    data: topVendorsData.map(v => v.bookings_count),
                    backgroundColor: 'rgba(111,66,193,0.8)',
                    borderRadius: 10, borderSkipped: false,
                    maxBarThickness: 40,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f5f5f5' } },
                    y: { grid: { display: false } }
                }
            }
        });
    }

    const topVenuesData = @json($mostBookedVenues);
    if (topVenuesData.length > 0 && document.getElementById('topVenuesChart')) {
        new Chart(document.getElementById('topVenuesChart'), {
            type: 'pie',
            data: {
                labels: topVenuesData.map(v => v.name),
                datasets: [{
                    data: topVenuesData.map(v => v.bookings_count),
                    backgroundColor: ['#e94560','#0d6efd','#198754','#ffc107','#6f42c1'],
                    borderWidth: 0, hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 12, usePointStyle: true, font: { size: 11 } }
                    }
                }
            }
        });
    }
</script>
@endpush

@endsection