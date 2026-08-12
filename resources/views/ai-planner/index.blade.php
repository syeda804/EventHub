@extends('layouts.app')
@section('title', 'AI Event Planner')

@section('content')

<div class="row g-4">

    {{-- Left: Form --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:25px;">
                <h5 style="color:#fff;font-weight:800;margin:0;">
                    <i class="bi bi-stars me-2" style="color:#e94560;"></i>AI Event Planner
                </h5>
                <p style="color:rgba(255,255,255,0.5);font-size:13px;margin-top:5px;margin-bottom:0;">
                    Tell us about your event and AI will create a complete plan!
                </p>
            </div>

            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-3 mb-4">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('ai.planner.generate') }}" method="POST" id="plannerForm">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                            Event Type *
                        </label>
                        <select name="event_type" class="form-select"
                                style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                onfocus="this.style.borderColor='#e94560'"
                                onblur="this.style.borderColor='#eee'">
                            <option value="">Select Event Type</option>
                            @foreach(['Wedding','Birthday Party','Corporate Seminar','Concert','Conference','Exhibition','Sports Event','Private Party'] as $type)
                                <option value="{{ $type }}" {{ old('event_type') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                            City *
                        </label>
                        <select name="city" class="form-select"
                                style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                onfocus="this.style.borderColor='#e94560'"
                                onblur="this.style.borderColor='#eee'">
                            <option value="">Select City</option>
                            @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad'] as $city)
                                <option value="{{ $city }}" {{ old('city') == $city ? 'selected' : '' }}>
                                    {{ $city }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                                Budget (Rs.) *
                            </label>
                            <input type="number" name="budget" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('budget') }}" placeholder="e.g. 500000"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                                Guests *
                            </label>
                            <input type="number" name="guests" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('guests') }}" placeholder="e.g. 200"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                            Event Date *
                        </label>
                        <input type="date" name="event_date" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                               value="{{ old('event_date') }}"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    <button type="submit" id="generateBtn"
                            style="width:100%;background:linear-gradient(135deg,#e94560,#f97316);
                                   color:#fff;border:none;padding:15px;border-radius:12px;
                                   font-size:15px;font-weight:700;cursor:pointer;">
                        <i class="bi bi-stars me-2"></i>Generate AI Plan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right: Plans --}}
    <div class="col-lg-7">

        {{-- Latest Plan --}}
        @if($plans->count() > 0)
        @php $latest = $plans->first(); @endphp
        <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#e94560,#f97316);padding:20px 25px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 style="color:#fff;font-weight:800;margin:0;">Latest AI Plan</h6>
                        <div style="color:rgba(255,255,255,0.7);font-size:12px;margin-top:3px;">
                            {{ $latest->event_type }} • {{ $latest->city }} •
                            {{ $latest->guests }} guests • Rs. {{ number_format($latest->budget, 0) }}
                        </div>
                    </div>
                    <div style="background:rgba(255,255,255,0.2);padding:8px 16px;border-radius:20px;font-size:12px;color:#fff;font-weight:600;">
                        {{ \Carbon\Carbon::parse($latest->created_at)->diffForHumans() }}
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div style="background:#f8f9fa;border-radius:12px;padding:20px;
                            font-size:14px;line-height:1.9;color:#444;
                            white-space:pre-wrap;max-height:400px;overflow-y:auto;">
                    {{ $latest->ai_response }}
                </div>
                <div class="d-flex gap-3 mt-3 flex-wrap">
                    <a href="{{ route('events.create') }}"
                       style="background:linear-gradient(135deg,#e94560,#f97316);
                              color:#fff;padding:11px 25px;border-radius:12px;
                              font-size:13px;font-weight:700;text-decoration:none;">
                        <i class="bi bi-calendar-plus me-2"></i>Create Event from Plan
                    </a>
                    <a href="{{ route('packages.index') }}"
                       style="background:#f8f9fa;color:#333;border:2px solid #eee;
                              padding:11px 25px;border-radius:12px;font-size:13px;
                              font-weight:700;text-decoration:none;">
                        <i class="bi bi-box me-2"></i>View Packages
                    </a>
                </div>
            </div>
        </div>
        @else
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-5 text-center">
                <div style="font-size:60px;margin-bottom:20px;">🤖</div>
                <h5 class="fw-bold">No plans yet!</h5>
                <p class="text-muted">Fill the form and let AI create your perfect event plan!</p>
            </div>
        </div>
        @endif

        {{-- Previous Plans --}}
        @if($plans->count() > 1)
        <h6 class="fw-bold mb-3">Previous Plans</h6>
        @foreach($plans->skip(1) as $plan)
        <div class="card border-0 shadow-sm mb-3" style="border-radius:16px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold" style="font-size:14px;">
                            {{ $plan->event_type }} — {{ $plan->city }}
                        </div>
                        <div style="font-size:12px;color:#999;">
                            {{ $plan->guests }} guests • Rs. {{ number_format($plan->budget, 0) }} •
                            {{ \Carbon\Carbon::parse($plan->created_at)->format('d M Y') }}
                        </div>
                    </div>
                    <button onclick="togglePlan({{ $plan->id }})"
                            style="background:#f8f9fa;border:none;border-radius:8px;
                                   padding:6px 14px;font-size:12px;cursor:pointer;">
                        View
                    </button>
                </div>
                <div id="plan-{{ $plan->id }}" style="display:none;margin-top:12px;">
                    <div style="background:#f8f9fa;border-radius:10px;padding:15px;
                                font-size:13px;line-height:1.8;color:#555;white-space:pre-wrap;">
                        {{ $plan->ai_response }}
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        @endif

    </div>
</div>

@push('scripts')
<script>
document.getElementById('plannerForm').addEventListener('submit', function() {
    const btn = document.getElementById('generateBtn');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Generating...';
    btn.disabled = true;
});

function togglePlan(id) {
    const el = document.getElementById('plan-' + id);
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}
</script>
@endpush

@endsection