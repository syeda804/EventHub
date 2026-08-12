@extends('layouts.app')
@section('title', 'Browse Events')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Browse Events</h4>
        <p class="text-muted mb-0">Discover amazing events happening around you</p>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
    </div>
@endif

{{-- Search & Filter Bar --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
    <div class="card-body p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text border-0 bg-light">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control border-0 bg-light"
                           placeholder="Search events..." onkeyup="filterEvents()">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 bg-light" id="categoryFilter" onchange="filterEvents()">
                    <option value="">All Categories</option>
                    <option value="Technology">💻 Technology</option>
                    <option value="Business">💼 Business</option>
                    <option value="Education">🎓 Education</option>
                    <option value="Sports">⚽ Sports</option>
                    <option value="Entertainment">🎵 Entertainment</option>
                    <option value="Workshop">🛠️ Workshop</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 bg-light" id="priceFilter" onchange="filterEvents()">
                    <option value="">All Prices</option>
                    <option value="free">Free Only</option>
                    <option value="paid">Paid Only</option>
                    <option value="upcoming">Upcoming Only</option>
                    <option value="ended">Ended Only</option>
                </select>
            </div>
        </div>
    </div>
</div>

{{-- Events Grid --}}
@if($events->count() > 0)
<div class="row g-4" id="eventsGrid">
    @foreach($events as $event)
    @php
        $isEnded = \Carbon\Carbon::parse($event->event_date)->endOfDay()->isPast();
    @endphp
    <div class="col-md-4 event-item"
         data-category="{{ $event->category }}"
         data-price="{{ $event->ticket_price == 0 ? 'free' : 'paid' }}"
         data-status="{{ $isEnded ? 'ended' : 'upcoming' }}"
         data-title="{{ strtolower($event->title) }}">
        <div class="card border-0 shadow-sm h-100"
             style="border-radius:20px; overflow:hidden; transition:all 0.3s; {{ $isEnded ? 'opacity:0.75;' : '' }}"
             onmouseover="this.style.transform='translateY(-8px)';this.style.boxShadow='0 20px 50px rgba(0,0,0,0.15)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow=''">

            {{-- Banner --}}
            <div style="position:relative; overflow:hidden; height:200px;">
                @if($event->banner_image)
                    <img src="{{ asset('storage/' . $event->banner_image) }}"
                         style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s;{{ $isEnded ? 'filter:grayscale(60%);' : '' }}"
                         onmouseover="this.style.transform='scale(1.05)'"
                         onmouseout="this.style.transform='scale(1)'"
                         alt="{{ $event->title }}">
                @else
                    <div style="width:100%;height:100%;
                                background:linear-gradient(135deg,#1a1a2e,#e94560);
                                display:flex;align-items:center;justify-content:center;
                                {{ $isEnded ? 'filter:grayscale(60%);' : '' }}">
                        <i class="bi bi-calendar-event" style="font-size:50px;color:rgba(255,255,255,0.3);"></i>
                    </div>
                @endif

                {{-- Category Badge --}}
                <div style="position:absolute;top:15px;left:15px;">
                    <span style="background:rgba(0,0,0,0.7);backdrop-filter:blur(10px);
                                 color:#fff;padding:5px 14px;border-radius:20px;
                                 font-size:11px;font-weight:700;text-transform:uppercase;
                                 letter-spacing:0.5px;">
                        {{ $event->category }}
                    </span>
                </div>

                {{-- Price / Ended Badge --}}
                <div style="position:absolute;top:15px;right:15px;">
                    @if($isEnded)
                        <span style="background:#6c757d;color:#fff;padding:5px 14px;
                                     border-radius:20px;font-size:12px;font-weight:700;">
                            <i class="bi bi-clock-history me-1"></i>Ended
                        </span>
                    @elseif($event->ticket_price == 0)
                        <span style="background:#22c55e;color:#fff;padding:5px 14px;
                                     border-radius:20px;font-size:12px;font-weight:700;">
                            FREE
                        </span>
                    @else
                        <span style="background:linear-gradient(135deg,#e94560,#f97316);
                                     color:#fff;padding:5px 14px;border-radius:20px;
                                     font-size:12px;font-weight:700;">
                            Rs. {{ number_format($event->ticket_price, 0) }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Body --}}
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3" style="font-size:17px;line-height:1.4;">
                    {{ $event->title }}
                </h5>

                <div class="d-flex flex-column gap-2 mb-3">
                    <div style="font-size:13px;color:#666;">
                        <i class="bi bi-geo-alt-fill text-danger me-2"></i>{{ $event->venue }}
                    </div>
                    <div style="font-size:13px;color:#666;">
                        <i class="bi bi-calendar-fill text-primary me-2"></i>
                        {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                        at {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}
                    </div>
                    <div style="font-size:13px;color:#666;">
                        <i class="bi bi-people-fill text-success me-2"></i>
                        {{ $event->capacity - $event->booked_seats }} seats left
                        <span style="color:#ccc;">/ {{ $event->capacity }}</span>
                    </div>
                </div>

                {{-- Seats Progress --}}
                <div class="mb-4">
                    @php $percent = ($event->booked_seats / $event->capacity) * 100; @endphp
                    <div style="background:#f0f0f0;border-radius:10px;height:6px;overflow:hidden;">
                        <div style="width:{{ $percent }}%;height:100%;
                                    background:linear-gradient(135deg,#e94560,#f97316);
                                    border-radius:10px;"></div>
                    </div>
                    <div style="font-size:11px;color:#999;margin-top:5px;">
                        {{ round($percent) }}% booked
                    </div>
                </div>

                @if($isEnded)
                    <button disabled
                       style="background:#e9ecef;color:#adb5bd;border:none;padding:12px;
                              border-radius:12px;font-size:14px;font-weight:700;width:100%;
                              cursor:not-allowed;">
                        <i class="bi bi-slash-circle me-1"></i>Event Ended
                    </button>
                @else
                    <a href="{{ route('events.detail', $event) }}"
                       style="background:linear-gradient(135deg,#e94560,#f97316);
                              color:#fff;border:none;padding:12px;border-radius:12px;
                              font-size:14px;font-weight:700;width:100%;
                              display:block;text-align:center;text-decoration:none;
                              transition:all 0.3s;box-shadow:0 5px 15px rgba(233,69,96,0.25);"
                       onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 10px 25px rgba(233,69,96,0.4)'"
                       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 5px 15px rgba(233,69,96,0.25)'">
                        View Details <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- No results --}}
<div id="noResults" class="d-none text-center py-5">
    <i class="bi bi-search" style="font-size:50px;color:#dee2e6;"></i>
    <h5 class="mt-3 text-muted">No events found</h5>
    <p class="text-muted">Try different search terms or filters</p>
</div>

@else
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:linear-gradient(135deg,rgba(233,69,96,0.1),rgba(249,115,22,0.1));
                border-radius:25px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
        <i class="bi bi-calendar-x" style="font-size:45px;color:#e94560;"></i>
    </div>
    <h5 class="fw-bold">No events available right now</h5>
    <p class="text-muted">Check back later for upcoming events!</p>
</div>
@endif

@push('scripts')
<script>
function filterEvents() {
    const search   = document.getElementById('searchInput').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value.toLowerCase();
    const price    = document.getElementById('priceFilter').value.toLowerCase();
    const items    = document.querySelectorAll('.event-item');
    let visible    = 0;

    items.forEach(item => {
        const title    = item.dataset.title;
        const cat      = item.dataset.category.toLowerCase();
        const pr       = item.dataset.price;
        const status   = item.dataset.status;

        const matchSearch   = title.includes(search);
        const matchCategory = !category || cat === category;
        const matchPrice    = !price || pr === price || pr === status;

        if (matchSearch && matchCategory && matchPrice) {
            item.style.display = '';
            visible++;
        } else {
            item.style.display = 'none';
        }
    });

    document.getElementById('noResults').classList.toggle('d-none', visible > 0);
}
</script>
@endpush

@endsection