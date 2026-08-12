@extends('layouts.app')
@section('title', 'List Your Venue')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('venues.index') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">List Your Venue</h4>
        <p class="text-muted mb-0 small">Add your venue to EventHub marketplace</p>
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

                <form action="{{ route('venues.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Venue Name *</label>
                        <input type="text" name="name" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                               value="{{ old('name') }}" placeholder="e.g. Royal Palace Banquet"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Category *</label>
                            <select name="category" class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                <option value="">Select Type</option>
                                @foreach(['Wedding Hall','Banquet Hall','Conference Room','Concert Arena','Birthday Hall','Rooftop','Farmhouse','Other'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Venue Type *</label>
                            <select name="venue_type" class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                <option value="">Indoor / Outdoor</option>
                                @foreach(['Indoor','Outdoor'] as $type)
                                    <option value="{{ $type }}" {{ old('venue_type') == $type ? 'selected' : '' }}>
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
                                <option value="">Select City</option>
                                @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad'] as $city)
                                    <option value="{{ $city }}" {{ old('city') == $city ? 'selected' : '' }}>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Area / Locality</label>
                        <input type="text" name="area" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                               value="{{ old('area') }}" placeholder="e.g. Clifton, DHA, Gulberg"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Address *</label>
                        <input type="text" name="address" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                               value="{{ old('address') }}" placeholder="Full address"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Description *</label>
                        <textarea name="description" class="form-control"
                                  style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                  rows="3" placeholder="Describe your venue..."
                                  onfocus="this.style.borderColor='#e94560'"
                                  onblur="this.style.borderColor='#eee'">{{ old('description') }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Min Guests *</label>
                            <input type="number" name="min_capacity" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('min_capacity') }}" placeholder="50"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Max Guests *</label>
                            <input type="number" name="max_capacity" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('max_capacity') }}" placeholder="500"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Price/Day (Rs.) *</label>
                            <input type="number" name="price_per_day" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('price_per_day') }}" placeholder="150000"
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
                                           {{ in_array($amenity, old('amenities', [])) ? 'checked' : '' }}>
                                    {{ $amenity }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Image --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Venue Image</label>
                        <div style="border:2px dashed #eee;border-radius:12px;padding:25px;
                                    text-align:center;cursor:pointer;"
                             onclick="document.getElementById('venueImg').click()"
                             onmouseover="this.style.borderColor='#e94560'"
                             onmouseout="this.style.borderColor='#eee'">
                            <div id="venueUploadPrompt">
                                <i class="bi bi-cloud-upload" style="font-size:30px;color:#ccc;"></i>
                                <div style="font-size:13px;color:#999;margin-top:8px;">Click to upload venue image</div>
                            </div>
                            <img id="venueImgPreview" src="" style="max-height:120px;border-radius:8px;display:none;">
                        </div>
                        <input type="file" id="venueImg" name="image" accept="image/*"
                               style="display:none;" onchange="previewVenueImg(this)">
                    </div>

                    <button type="submit"
                            style="background:linear-gradient(135deg,#e94560,#f97316);
                                   color:#fff;border:none;padding:14px 35px;
                                   border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">
                        <i class="bi bi-check-circle me-2"></i>Submit for Approval
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:20px 25px;">
                <h6 style="color:#fff;font-weight:700;margin:0;">
                    <i class="bi bi-building me-2" style="color:#e94560;"></i>Why List Your Venue?
                </h6>
            </div>
            <div class="p-4">
                @foreach(['Reach thousands of organizers','Get direct bookings online','Manage availability easily','Receive secure payments'] as $benefit)
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:32px;height:32px;background:rgba(233,69,96,0.1);
                                border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-check-lg text-danger"></i>
                    </div>
                    <span style="font-size:14px;">{{ $benefit }}</span>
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