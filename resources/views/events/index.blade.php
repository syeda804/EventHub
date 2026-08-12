@extends('layouts.app')
@section('title', 'My Events')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">My Events</h4>
        <p class="text-muted mb-0">Manage your created events</p>
    </div>
    <a href="{{ route('events.create') }}"
       style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;
              padding:10px 25px;border-radius:50px;text-decoration:none;
              font-size:14px;font-weight:600;box-shadow:0 5px 15px rgba(233,69,96,0.3);">
        <i class="bi bi-plus-circle me-2"></i>Create Event
    </a>
</div>


{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-primary">{{ $events->count() }}</div>
            <div class="text-muted small">Total Events</div>
            <div style="height:3px;background:linear-gradient(135deg,#0d6efd,#6610f2);margin-top:10px;"></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-warning">
                {{ $events->where('status','pending')->count() }}
            </div>
            <div class="text-muted small">Pending</div>
            <div style="height:3px;background:linear-gradient(135deg,#ffc107,#fd7e14);margin-top:10px;"></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-success">
                {{ $events->where('status','approved')->count() }}
            </div>
            <div class="text-muted small">Approved</div>
            <div style="height:3px;background:linear-gradient(135deg,#198754,#20c997);margin-top:10px;"></div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold" style="color:#e94560;">
                {{ $events->sum('booked_seats') }}
            </div>
            <div class="text-muted small">Total Bookings</div>
            <div style="height:3px;background:linear-gradient(135deg,#e94560,#f97316);margin-top:10px;"></div>
        </div>
    </div>
</div>

@if($events->count() > 0)

{{-- Events Grid --}}
<div class="row g-4">
    @foreach($events as $event)
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px;overflow:hidden;transition:all 0.3s;"
             onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 40px rgba(0,0,0,0.12)'"
             onmouseout="this.style.transform='';this.style.boxShadow=''">

            {{-- Banner --}}
            <div style="position:relative;height:180px;overflow:hidden;">
                @if($event->banner_image)
                    <img src="{{ asset('storage/' . $event->banner_image) }}"
                         style="width:100%;height:100%;object-fit:cover;" alt="">
                @else
                    <div style="width:100%;height:100%;
                                background:linear-gradient(135deg,#1a1a2e,#e94560);
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-calendar-event" style="font-size:45px;color:rgba(255,255,255,0.2);"></i>
                    </div>
                @endif

                {{-- Status --}}
                <div style="position:absolute;top:12px;left:12px;">
                    @if($event->status == 'pending')
                        <span style="background:rgba(255,193,7,0.9);backdrop-filter:blur(10px);
                                     color:#000;padding:4px 12px;border-radius:20px;
                                     font-size:11px;font-weight:700;">⏳ Pending</span>
                    @elseif($event->status == 'approved')
                        <span style="background:rgba(25,135,84,0.9);backdrop-filter:blur(10px);
                                     color:#fff;padding:4px 12px;border-radius:20px;
                                     font-size:11px;font-weight:700;">✓ Approved</span>
                    @elseif($event->status == 'rejected')
                        <span style="background:rgba(220,53,69,0.9);backdrop-filter:blur(10px);
                                     color:#fff;padding:4px 12px;border-radius:20px;
                                     font-size:11px;font-weight:700;">✗ Rejected</span>
                    @endif
                </div>

                {{-- Price --}}
                <div style="position:absolute;top:12px;right:12px;">
                    @if($event->ticket_price == 0)
                        <span style="background:rgba(34,197,94,0.9);color:#fff;
                                     padding:4px 12px;border-radius:20px;
                                     font-size:11px;font-weight:700;">FREE</span>
                    @else
                        <span style="background:linear-gradient(135deg,#e94560,#f97316);
                                     color:#fff;padding:4px 12px;border-radius:20px;
                                     font-size:11px;font-weight:700;">
                            Rs. {{ number_format($event->ticket_price, 0) }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Body --}}
            <div class="card-body p-4">
                <span style="background:rgba(13,202,240,0.1);color:#0dcaf0;
                             padding:3px 12px;border-radius:20px;font-size:11px;
                             font-weight:700;text-transform:uppercase;">
                    {{ $event->category }}
                </span>
                <h6 class="fw-bold mt-2 mb-3" style="font-size:16px;line-height:1.4;">
                    {{ $event->title }}
                </h6>

                <div class="d-flex flex-column gap-1 mb-3">
                    <div style="font-size:12px;color:#888;">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $event->venue }}
                    </div>
                    <div style="font-size:12px;color:#888;">
                        <i class="bi bi-calendar-fill text-primary me-1"></i>
                        {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                    </div>
                </div>

                {{-- Capacity --}}
                <div class="mb-3">
                    @php $percent = $event->capacity > 0 ? ($event->booked_seats / $event->capacity) * 100 : 0; @endphp
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:11px;color:#888;">Bookings</span>
                        <span style="font-size:11px;font-weight:700;color:#e94560;">
                            {{ $event->booked_seats }}/{{ $event->capacity }}
                        </span>
                    </div>
                    <div style="background:#f0f0f0;border-radius:10px;height:5px;overflow:hidden;">
                        <div style="width:{{ $percent }}%;height:100%;
                                    background:linear-gradient(135deg,#e94560,#f97316);
                                    border-radius:10px;"></div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="d-flex gap-2">
                    <a href="{{ route('events.show', $event) }}"
                       style="flex:1;background:#f8f9fa;color:#333;border:2px solid #eee;
                              padding:9px;border-radius:10px;font-size:12px;font-weight:700;
                              text-align:center;text-decoration:none;transition:all 0.3s;"
                       onmouseover="this.style.borderColor='#333'"
                       onmouseout="this.style.borderColor='#eee'">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('events.edit', $event) }}"
                       style="flex:1;background:rgba(255,193,7,0.1);color:#ffc107;
                              border:2px solid rgba(255,193,7,0.3);padding:9px;
                              border-radius:10px;font-size:12px;font-weight:700;
                              text-align:center;text-decoration:none;transition:all 0.3s;"
                       onmouseover="this.style.background='#ffc107';this.style.color='#000'"
                       onmouseout="this.style.background='rgba(255,193,7,0.1)';this.style.color='#ffc107'">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('events.destroy', $event) }}" method="POST"
                          onsubmit="return confirm('Delete this event?')" style="flex:1;">
                        @csrf
                        @method('DELETE')
                        <button style="width:100%;background:rgba(220,53,69,0.1);color:#dc3545;
                                       border:2px solid rgba(220,53,69,0.3);padding:9px;
                                       border-radius:10px;font-size:12px;font-weight:700;
                                       cursor:pointer;transition:all 0.3s;"
                                onmouseover="this.style.background='#dc3545';this.style.color='#fff'"
                                onmouseout="this.style.background='rgba(220,53,69,0.1)';this.style.color='#dc3545'">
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
    <div style="width:100px;height:100px;
                background:linear-gradient(135deg,rgba(233,69,96,0.1),rgba(249,115,22,0.1));
                border-radius:25px;display:flex;align-items:center;justify-content:center;
                margin:0 auto 20px;">
        <i class="bi bi-calendar-plus" style="font-size:45px;color:#e94560;"></i>
    </div>
    <h5 class="fw-bold">No events yet!</h5>
    <p class="text-muted">Create your first event to get started</p>
    <a href="{{ route('events.create') }}"
       style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;
              padding:12px 35px;border-radius:50px;text-decoration:none;
              font-weight:600;display:inline-block;margin-top:10px;">
        <i class="bi bi-plus-circle me-2"></i>Create Event
    </a>
</div>
@endif

@endsection