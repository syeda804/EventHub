@extends('layouts.app')
@section('title', 'Create Event')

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
        <h4 class="fw-bold mb-0">Create New Event</h4>
        <p class="text-muted mb-0 small">Fill in the details to create your event</p>
    </div>
</div>

@if($errors->any())
    <div class="alert border-0 rounded-3 shadow-sm mb-4"
         style="background:rgba(220,53,69,0.1);border-left:4px solid #dc3545 !important;
                color:#dc3545;">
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

                <form action="{{ route('events.store') }}" method="POST"
                      enctype="multipart/form-data" id="eventForm">
                    @csrf

                    {{-- Title --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;
                               text-transform:uppercase;letter-spacing:0.5px;">
                            Event Title *
                        </label>
                        <input type="text" name="title" id="eventTitle"
                               class="form-control"
                               style="border:2px solid #eee;border-radius:12px;
                                      padding:13px 16px;font-size:15px;"
                               value="{{ old('title') }}"
                               placeholder="Enter your event title"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'"
                               required>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0"
                                   style="font-size:13px;color:#555;
                                          text-transform:uppercase;letter-spacing:0.5px;">
                                Description *
                            </label>
                            <button type="button" onclick="generateAIDescription()"
                                    style="background:linear-gradient(135deg,rgba(233,69,96,0.1),rgba(249,115,22,0.1));
                                           border:1px solid rgba(233,69,96,0.3);color:#e94560;
                                           padding:6px 16px;border-radius:20px;font-size:12px;
                                           font-weight:700;cursor:pointer;transition:all 0.3s;"
                                    onmouseover="this.style.background='linear-gradient(135deg,#e94560,#f97316)';this.style.color='#fff'"
                                    onmouseout="this.style.background='linear-gradient(135deg,rgba(233,69,96,0.1),rgba(249,115,22,0.1))';this.style.color='#e94560'">
                                <i class="bi bi-stars me-1"></i>
                                <span id="aiButtonText">Generate with AI</span>
                            </button>
                        </div>
                        <textarea name="description" id="description"
                                  class="form-control"
                                  style="border:2px solid #eee;border-radius:12px;
                                         padding:13px 16px;font-size:15px;"
                                  rows="4"
                                  placeholder="Describe your event or use AI to generate"
                                  onfocus="this.style.borderColor='#e94560'"
                                  onblur="this.style.borderColor='#eee'">{{ old('description') }}</textarea>
                    </div>

                    {{-- Category & Ticket Type --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;
                                          text-transform:uppercase;letter-spacing:0.5px;">
                                Category *
                            </label>
                            <select name="category" id="eventCategory"
                                    class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;
                                           padding:13px 16px;font-size:15px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                <option value="">Select Category</option>
                                @foreach(['Technology','Business','Education','Sports','Entertainment','Workshop','Other'] as $cat)
                                    <option value="{{ $cat }}"
                                        {{ old('category') == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;
                                          text-transform:uppercase;letter-spacing:0.5px;">
                                Ticket Type *
                            </label>
                            <select name="ticket_type" id="ticketType"
                                    class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;
                                           padding:13px 16px;font-size:15px;"
                                    onchange="togglePrice()"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                <option value="free">🎟️ Free</option>
                                <option value="paid">💳 Paid</option>
                                <option value="vip">⭐ VIP</option>
                                <option value="student">🎓 Student</option>
                            </select>
                        </div>
                    </div>

                    {{-- Venue --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold"
                               style="font-size:13px;color:#555;
                                      text-transform:uppercase;letter-spacing:0.5px;">
                            Venue *
                        </label>
                        <input type="text" name="venue" id="eventVenue"
                               class="form-control"
                               style="border:2px solid #eee;border-radius:12px;
                                      padding:13px 16px;font-size:15px;"
                               value="{{ old('venue') }}"
                               placeholder="Event location / venue"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    {{-- Date & Time --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;
                                          text-transform:uppercase;letter-spacing:0.5px;">
                                Event Date *
                            </label>
                            <input type="date" name="event_date" id="eventDate"
                                   class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;
                                          padding:13px 16px;font-size:15px;"
                                   value="{{ old('event_date') }}"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;
                                          text-transform:uppercase;letter-spacing:0.5px;">
                                Event Time *
                            </label>
                            <input type="time" name="event_time"
                                   class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;
                                          padding:13px 16px;font-size:15px;"
                                   value="{{ old('event_time') }}"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    {{-- Price & Capacity --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6" id="priceField">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;
                                          text-transform:uppercase;letter-spacing:0.5px;">
                                Ticket Price (Rs.) *
                            </label>
                            <input type="number" name="ticket_price"
                                   class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;
                                          padding:13px 16px;font-size:15px;"
                                   value="{{ old('ticket_price', 0) }}"
                                   min="0" step="0.01"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"
                                   style="font-size:13px;color:#555;
                                          text-transform:uppercase;letter-spacing:0.5px;">
                                Capacity *
                            </label>
                            <input type="number" name="capacity"
                                   class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;
                                          padding:13px 16px;font-size:15px;"
                                   value="{{ old('capacity') }}"
                                   min="1" placeholder="Max attendees"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    {{-- Banner Image --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold"
                               style="font-size:13px;color:#555;
                                      text-transform:uppercase;letter-spacing:0.5px;">
                            Banner Image
                        </label>
                        <div style="border:2px dashed #eee;border-radius:12px;padding:30px;
                                    text-align:center;cursor:pointer;transition:all 0.3s;"
                             id="dropZone"
                             onclick="document.getElementById('bannerInput').click()"
                             onmouseover="this.style.borderColor='#e94560'"
                             onmouseout="this.style.borderColor='#eee'">
                            <div id="uploadPrompt">
                                <i class="bi bi-cloud-upload" style="font-size:35px;color:#ccc;"></i>
                                <div style="font-size:14px;color:#999;margin-top:10px;">
                                    Click to upload banner image
                                </div>
                                <div style="font-size:12px;color:#ccc;margin-top:5px;">
                                    JPG, PNG, GIF up to 2MB
                                </div>
                            </div>
                            <img id="imagePreview" src="" alt="Preview"
                                 style="max-height:150px;border-radius:8px;display:none;">
                        </div>
                        <input type="file" name="banner_image" id="bannerInput"
                               accept="image/*" style="display:none;"
                               onchange="previewImage(this)">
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
                            <i class="bi bi-check-circle me-2"></i>Create Event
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

    {{-- Right: Tips --}}
    <div class="col-lg-4">

        {{-- AI Tips --}}
        <div class="card border-0 shadow-sm mb-4"
             style="border-radius:20px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:20px 25px;">
                <h6 style="color:#fff;font-weight:700;margin:0;">
                    <i class="bi bi-stars me-2" style="color:#e94560;"></i>AI Assistant
                </h6>
            </div>
            <div class="p-4">
                <p class="text-muted" style="font-size:14px;line-height:1.7;">
                    Fill in the <strong>Title</strong>, <strong>Category</strong>,
                    <strong>Venue</strong>, and <strong>Date</strong> first, then click
                    <strong>"Generate with AI"</strong> to auto-generate a professional description!
                </p>
                <div style="background:rgba(233,69,96,0.05);border:1px solid rgba(233,69,96,0.1);
                            border-radius:10px;padding:12px;">
                    <div style="font-size:12px;color:#e94560;font-weight:700;margin-bottom:5px;">
                        💡 Pro Tip
                    </div>
                    <div style="font-size:13px;color:#666;">
                        AI-generated descriptions increase ticket sales by up to 40%!
                    </div>
                </div>
            </div>
        </div>

        {{-- Checklist --}}
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="font-size:15px;">
                    📋 Event Checklist
                </h6>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['title','Event Title'],
                        ['description','Description'],
                        ['category','Category'],
                        ['venue','Venue'],
                        ['date','Date & Time'],
                        ['capacity','Capacity'],
                    ] as $item)
                    <div class="d-flex align-items-center gap-2" id="check-{{ $item[0] }}">
                        <div style="width:20px;height:20px;border:2px solid #eee;
                                    border-radius:50%;flex-shrink:0;transition:all 0.3s;"
                             id="dot-{{ $item[0] }}"></div>
                        <span style="font-size:13px;color:#666;">{{ $item[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
// AI Description
function generateAIDescription() {
    const title    = document.getElementById('eventTitle').value;
    const category = document.getElementById('eventCategory').value;
    const venue    = document.getElementById('eventVenue').value;
    const date     = document.getElementById('eventDate').value;

    if (!title || !category || !venue || !date) {
        alert('Please fill Title, Category, Venue and Date first!');
        return;
    }

    const btn = document.getElementById('aiButtonText');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Generating...';

    fetch('{{ route("ai.description") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ title, category, venue, date })
    })
    .then(res => res.json())
    .then(data => {
        btn.innerHTML = 'Generate with AI';
        if (data.success) {
            document.getElementById('description').value = data.description;
        }
    })
    .catch(() => { btn.innerHTML = 'Generate with AI'; });
}

// Toggle price
function togglePrice() {
    const type = document.getElementById('ticketType').value;
    const field = document.getElementById('priceField');
    if (type === 'free') {
        field.style.opacity = '0.5';
        document.querySelector('[name=ticket_price]').value = 0;
    } else {
        field.style.opacity = '1';
    }
}

// Image preview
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

// Checklist
function updateChecklist() {
    const checks = {
        'title':    document.getElementById('eventTitle')?.value,
        'category': document.getElementById('eventCategory')?.value,
        'venue':    document.getElementById('eventVenue')?.value,
        'date':     document.getElementById('eventDate')?.value,
    };

    Object.keys(checks).forEach(key => {
        const dot = document.getElementById('dot-' + key);
        if (dot) {
            if (checks[key]) {
                dot.style.background = '#22c55e';
                dot.style.borderColor = '#22c55e';
            } else {
                dot.style.background = '';
                dot.style.borderColor = '#eee';
            }
        }
    });
}

document.getElementById('eventTitle')?.addEventListener('input', updateChecklist);
document.getElementById('eventCategory')?.addEventListener('change', updateChecklist);
document.getElementById('eventVenue')?.addEventListener('input', updateChecklist);
document.getElementById('eventDate')?.addEventListener('change', updateChecklist);
</script>
@endpush

@endsection