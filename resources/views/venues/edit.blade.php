@extends('layouts.app')
@section('title', 'Edit Venue')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('venues.my') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Edit Venue</h4>
        <p class="text-muted mb-0 small">Update your venue details</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 mb-4">
                        @foreach($errors->all() as $error)
                            <div><i class="bi bi-exclamation-circle me-2"></i>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('venues.update', $venue) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Venue Name *</label>
                        <input type="text" name="name" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                               value="{{ old('name', $venue->name) }}" placeholder="e.g. Royal Palace Banquet"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Venue Type *</label>
                            <select name="venue_type" class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                @foreach(['Indoor','Outdoor'] as $type)
                                    <option value="{{ $type }}" {{ old('venue_type', $venue->venue_type) == $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">City *</label>
                            <select name="city" class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad'] as $city)
                                    <option value="{{ $city }}" {{ old('city', $venue->city) == $city ? 'selected' : '' }}>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Area / Locality</label>
                            <input type="text" name="area" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('area', $venue->area) }}" placeholder="e.g. Clifton, DHA, Gulberg"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Address *</label>
                        <input type="text" name="address" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                               value="{{ old('address', $venue->address) }}" placeholder="Full address"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Description *</label>
                        <textarea name="description" class="form-control"
                                  style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                  rows="3" placeholder="Describe your venue..."
                                  onfocus="this.style.borderColor='#e94560'"
                                  onblur="this.style.borderColor='#eee'">{{ old('description', $venue->description) }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Min Guests *</label>
                            <input type="number" name="min_capacity" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('min_capacity', $venue->min_capacity) }}" placeholder="50"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Max Guests *</label>
                            <input type="number" name="max_capacity" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('max_capacity', $venue->max_capacity) }}" placeholder="500"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Price/Day (Rs.) *</label>
                            <input type="number" name="price_per_day" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('price_per_day', $venue->price_per_day) }}" placeholder="150000"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    {{-- Amenities --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Amenities</label>
                        <div class="row g-2">
                            @foreach(['Parking','Air Conditioning','WiFi','Generator','Stage','Sound System','Catering Available','Security'] as $amenity)
                            <div class="col-md-3 col-6">
                                <label style="display:flex;align-items:center;gap:8px;
                                              background:#f8f9fa;border:2px solid #eee;
                                              border-radius:10px;padding:10px 12px;
                                              cursor:pointer;font-size:13px;transition:all 0.2s;"
                                       onmouseover="this.style.borderColor='#e94560'"
                                       onmouseout="if(!this.querySelector('input').checked) this.style.borderColor='#eee'">
                                    <input type="checkbox" name="amenities[]" value="{{ $amenity }}"
                                           style="accent-color:#e94560;"
                                           {{ in_array($amenity, old('amenities', $venue->amenities ?? [])) ? 'checked' : '' }}>
                                    {{ $amenity }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Image --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Venue Image</label>
                        <div style="border:2px dashed #eee;border-radius:12px;padding:15px;
                                    text-align:center;cursor:pointer;"
                             onclick="document.getElementById('venueImg').click()"
                             onmouseover="this.style.borderColor='#e94560'"
                             onmouseout="this.style.borderColor='#eee'">
                            <div id="venueUploadPrompt">
                                @if($venue->image)
                                    <img src="{{ Storage::url($venue->image) }}" style="max-height:120px;border-radius:8px;">
                                    <div style="font-size:12px;color:#999;margin-top:8px;">Click to replace image</div>
                                @else
                                    <i class="bi bi-cloud-upload" style="font-size:30px;color:#ccc;"></i>
                                    <div style="font-size:13px;color:#999;margin-top:8px;">Click to upload venue image</div>
                                @endif
                            </div>
                            <img id="venueImgPreview" src="" style="max-height:120px;border-radius:8px;display:none;">
                        </div>
                        <input type="file" id="venueImg" name="image" accept="image/*"
                               style="display:none;" onchange="previewVenueImg(this)">
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit"
                                style="background:linear-gradient(135deg,#e94560,#f97316);
                                       color:#fff;border:none;padding:14px 35px;
                                       border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">
                            <i class="bi bi-check-circle me-2"></i>Update Venue
                        </button>
                        <a href="{{ route('venues.my') }}"
                           style="background:#f8f9fa;color:#333;border:2px solid #eee;
                                  padding:14px 25px;border-radius:12px;font-size:14px;
                                  font-weight:700;text-decoration:none;">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:20px 25px;">
                <h6 style="color:#fff;font-weight:700;margin:0;">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#e94560;"></i>Listing Snapshot
                </h6>
            </div>
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid #f0f0f0;">
                    <span style="font-size:13px;color:#888;">Status</span>
                    @if($venue->status == 'approved')
                        <span style="background:rgba(25,135,84,0.1);color:#198754;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">✓ Approved</span>
                    @elseif($venue->status == 'pending')
                        <span style="background:rgba(255,193,7,0.15);color:#997404;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">⏳ Pending</span>
                    @else
                        <span style="background:rgba(220,53,69,0.1);color:#dc3545;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">✗ Rejected</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid #f0f0f0;">
                    <span style="font-size:13px;color:#888;">Rating</span>
                    <span style="font-size:14px;font-weight:700;"><i class="bi bi-star-fill text-warning me-1"></i>{{ $venue->rating ?: '5.0' }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid #f0f0f0;">
                    <span style="font-size:13px;color:#888;">Venue Type</span>
                    <span style="font-size:14px;font-weight:700;">{{ $venue->venue_type ?: '—' }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span style="font-size:13px;color:#888;">Capacity</span>
                    <span style="font-size:14px;font-weight:700;">{{ $venue->min_capacity }}–{{ $venue->max_capacity }}</span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4" style="border-radius:20px;">
            <div class="p-4">
                <h6 class="fw-bold mb-3" style="font-size:14px;">
                    <i class="bi bi-lightbulb me-2" style="color:#e94560;"></i>Tips for Better Bookings
                </h6>
                @foreach(['Keep photos bright and high-resolution','Mention nearby landmarks in the description','Update pricing to stay competitive','Respond quickly to booking requests'] as $tip)
                <div class="d-flex align-items-start gap-2 mb-3">
                    <i class="bi bi-check-circle-fill" style="color:#198754;font-size:14px;margin-top:2px;"></i>
                    <span style="font-size:13px;color:#555;">{{ $tip }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewVenueImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('venueUploadPrompt').style.display = 'none';
            const p = document.getElementById('venueImgPreview');
            p.src = e.target.result;
            p.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
