@extends('layouts.app')
@section('title', 'Edit Event')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('events.index') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;transition:all 0.3s;"
       onmouseover="this.style.borderColor='#e94560';this.style.color='#e94560'"
       onmouseout="this.style.borderColor='#eee';this.style.color='#333'">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Edit Event</h4>
        <p class="text-muted mb-0 small">Update your event details</p>
    </div>
</div>

@if($errors->any())
    <div class="alert border-0 rounded-3 shadow-sm mb-4"
         style="background:rgba(220,53,69,0.1);border-left:4px solid #dc3545 !important;color:#dc3545;">
        @foreach($errors->all() as $error)
            <div><i class="bi bi-exclamation-circle me-2"></i>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="row g-4">

    {{-- Left: Form --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">

                <form action="{{ route('events.update', $event) }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold"
                               style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                            Event Title *
                        </label>
                        <input type="text" name="title" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                               value="{{ old('title', $event->title) }}"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'" required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold"
                               style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                            Description *
                        </label>
                        <textarea name="description" class="form-control"
                                  style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                                  rows="4"
                                  onfocus="this.style.borderColor='#e94560'"
                                  onblur="this.style.borderColor='#eee'">{{ old('description', $event->description) }}</textarea>
                    </div>

                    {{-- Category & Ticket Type --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                                Category *
                            </label>
                            <select name="category" class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                @foreach(['Technology','Business','Education','Sports','Entertainment','Workshop','Other'] as $cat)
                                    <option value="{{ $cat }}"
                                        {{ old('category', $event->category) == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                                Ticket Type *
                            </label>
                            <select name="ticket_type" class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                @foreach(['free','paid','vip','student'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('ticket_type', $event->ticket_type) == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Venue --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold"
                               style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                            Venue *
                        </label>
                        <input type="text" name="venue" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                               value="{{ old('venue', $event->venue) }}"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    {{-- Date & Time --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                                Event Date *
                            </label>
                            <input type="date" name="event_date" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                                   value="{{ old('event_date', $event->event_date) }}"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                                Event Time *
                            </label>
                            <input type="time" name="event_time" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                                   value="{{ old('event_time', $event->event_time) }}"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    {{-- Price & Capacity --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                                Ticket Price (Rs.) *
                            </label>
                            <input type="number" name="ticket_price" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                                   value="{{ old('ticket_price', $event->ticket_price) }}"
                                   min="0" step="0.01"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                                Capacity *
                            </label>
                            <input type="number" name="capacity" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;font-size:15px;"
                                   value="{{ old('capacity', $event->capacity) }}"
                                   min="1"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    {{-- Banner Image --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold"
                               style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">
                            Banner Image
                        </label>

                        @if($event->banner_image)
                        <div class="mb-3 d-flex align-items-center gap-3"
                             style="background:#f8f9fa;border-radius:12px;padding:15px;">
                            <img src="{{ asset('storage/' . $event->banner_image) }}"
                                 style="height:60px;width:100px;object-fit:cover;border-radius:8px;">
                            <div>
                                <div style="font-size:13px;font-weight:600;">Current Banner</div>
                                <div style="font-size:12px;color:#999;">
                                    Upload new image to replace
                                </div>
                            </div>
                        </div>
                        @endif

                        <div style="border:2px dashed #eee;border-radius:12px;padding:25px;
                                    text-align:center;cursor:pointer;transition:all 0.3s;"
                             onclick="document.getElementById('bannerInput').click()"
                             onmouseover="this.style.borderColor='#e94560'"
                             onmouseout="this.style.borderColor='#eee'">
                            <div id="uploadPrompt">
                                <i class="bi bi-cloud-upload" style="font-size:30px;color:#ccc;"></i>
                                <div style="font-size:13px;color:#999;margin-top:8px;">
                                    Click to upload new banner
                                </div>
                            </div>
                            <img id="imagePreview" src="" alt=""
                                 style="max-height:120px;border-radius:8px;display:none;">
                        </div>
                        <input type="file" name="banner_image" id="bannerInput"
                               accept="image/*" style="display:none;"
                               onchange="previewImage(this)">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-3">
                        <button type="submit"
                                style="background:linear-gradient(135deg,#e94560,#f97316);
                                       color:#fff;border:none;padding:14px 35px;
                                       border-radius:12px;font-size:15px;font-weight:700;
                                       cursor:pointer;transition:all 0.3s;
                                       box-shadow:0 5px 20px rgba(233,69,96,0.3);"
                                onmouseover="this.style.transform='translateY(-2px)'"
                                onmouseout="this.style.transform=''">
                            <i class="bi bi-check-circle me-2"></i>Update Event
                        </button>
                        <a href="{{ route('events.index') }}"
                           style="background:#f8f9fa;color:#333;border:2px solid #eee;
                                  padding:14px 25px;border-radius:12px;font-size:15px;
                                  font-weight:600;text-decoration:none;transition:all 0.3s;"
                           onmouseover="this.style.borderColor='#333'"
                           onmouseout="this.style.borderColor='#eee'">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Right: Event Info --}}
    <div class="col-lg-4">

        {{-- Current Status --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:20px 25px;">
                <h6 style="color:#fff;font-weight:700;margin:0;">
                    <i class="bi bi-info-circle me-2" style="color:#e94560;"></i>
                    Event Status
                </h6>
            </div>
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span style="font-size:13px;color:#666;">Current Status</span>
                    @if($event->status == 'pending')
                        <span style="background:rgba(255,193,7,0.1);color:#ffc107;
                                     border:1px solid rgba(255,193,7,0.3);
                                     padding:4px 14px;border-radius:20px;
                                     font-size:12px;font-weight:700;">⏳ Pending</span>
                    @elseif($event->status == 'approved')
                        <span style="background:rgba(25,135,84,0.1);color:#198754;
                                     border:1px solid rgba(25,135,84,0.3);
                                     padding:4px 14px;border-radius:20px;
                                     font-size:12px;font-weight:700;">✓ Approved</span>
                    @else
                        <span style="background:rgba(220,53,69,0.1);color:#dc3545;
                                     border:1px solid rgba(220,53,69,0.3);
                                     padding:4px 14px;border-radius:20px;
                                     font-size:12px;font-weight:700;">✗ Rejected</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                    <span style="color:#666;">Bookings</span>
                    <span class="fw-bold" style="color:#e94560;">
                        {{ $event->booked_seats }}/{{ $event->capacity }}
                    </span>
                </div>
                <div style="background:#f0f0f0;border-radius:10px;height:6px;overflow:hidden;">
                    @php $percent = $event->capacity > 0 ? ($event->booked_seats / $event->capacity) * 100 : 0; @endphp
                    <div style="width:{{ $percent }}%;height:100%;
                                background:linear-gradient(135deg,#e94560,#f97316);
                                border-radius:10px;"></div>
                </div>
                <div style="font-size:11px;color:#999;margin-top:5px;">
                    {{ round($percent) }}% booked
                </div>
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card border-0 shadow-sm"
             style="border-radius:20px;border:1px solid rgba(220,53,69,0.15) !important;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-2 text-danger" style="font-size:15px;">
                    ⚠️ Danger Zone
                </h6>
                <p class="text-muted mb-3" style="font-size:13px;">
                    Deleting this event will remove all bookings and data permanently.
                </p>
                <form action="{{ route('events.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Are you sure? This cannot be undone!')">
                    @csrf
                    @method('DELETE')
                    <button style="background:rgba(220,53,69,0.1);color:#dc3545;
                                   border:2px solid rgba(220,53,69,0.3);
                                   padding:10px 20px;border-radius:10px;
                                   font-size:13px;font-weight:700;cursor:pointer;
                                   transition:all 0.3s;width:100%;"
                            onmouseover="this.style.background='#dc3545';this.style.color='#fff'"
                            onmouseout="this.style.background='rgba(220,53,69,0.1)';this.style.color='#dc3545'">
                        <i class="bi bi-trash me-2"></i>Delete This Event
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('uploadPrompt').style.display = 'none';
            const preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection