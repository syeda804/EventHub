@extends('layouts.app')
@section('title', 'Edit Vendor')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('vendors.my') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Edit Vendor Profile</h4>
        <p class="text-muted mb-0 small">Update your business details</p>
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

                <form action="{{ route('vendors.update', $vendor) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Business Name *</label>
                        <input type="text" name="business_name" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                               value="{{ old('business_name', $vendor->business_name) }}" placeholder="Your business name"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Category</label>
                            <input type="text" class="form-control" value="{{ $vendor->category }}" disabled
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;background:#f8f9fa;">
                            <div class="small text-muted mt-1">Category can't be changed after registration.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Phone *</label>
                            <input type="text" name="phone" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('phone', $vendor->phone) }}" placeholder="03XX-XXXXXXX"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Description *</label>
                        <textarea name="description" class="form-control"
                                  style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                  rows="4" placeholder="Describe your services..."
                                  onfocus="this.style.borderColor='#e94560'"
                                  onblur="this.style.borderColor='#eee'">{{ old('description', $vendor->description) }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">City *</label>
                            <select name="city" class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                <option value="">Select City</option>
                                @foreach(['Karachi','Lahore','Islamabad','Rawalpindi','Peshawar','Quetta','Multan','Faisalabad'] as $city)
                                    <option value="{{ $city }}" {{ old('city', $vendor->city) == $city ? 'selected' : '' }}>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Area / Locality</label>
                            <input type="text" name="area" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('area', $vendor->area) }}" placeholder="e.g. DHA, Gulshan"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Location *</label>
                            <input type="text" name="location" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('location', $vendor->location) }}" placeholder="Full address"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Starting Price (Rs.) *</label>
                            <input type="number" name="price_from" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('price_from', $vendor->price_from) }}" min="0"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Portfolio Image</label>
                        <div style="border:2px dashed #eee;border-radius:12px;padding:15px;text-align:center;cursor:pointer;"
                             onclick="document.getElementById('imgInput').click()"
                             onmouseover="this.style.borderColor='#e94560'"
                             onmouseout="this.style.borderColor='#eee'">
                            <div id="uploadPrompt">
                                @if($vendor->portfolio_image)
                                    <img src="{{ Storage::url($vendor->portfolio_image) }}" style="max-height:120px;border-radius:8px;">
                                    <div style="font-size:12px;color:#999;margin-top:8px;">Click to replace image</div>
                                @else
                                    <i class="bi bi-cloud-upload" style="font-size:30px;color:#ccc;"></i>
                                    <div style="font-size:13px;color:#999;margin-top:8px;">Click to upload portfolio image</div>
                                @endif
                            </div>
                            <img id="imgPreview" src="" style="max-height:120px;border-radius:8px;display:none;">
                        </div>
                        <input type="file" id="imgInput" name="portfolio_image" accept="image/*"
                               style="display:none;" onchange="previewImg(this)">
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit"
                                style="background:linear-gradient(135deg,#e94560,#f97316);
                                       color:#fff;border:none;padding:14px 35px;
                                       border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;">
                            <i class="bi bi-check-circle me-2"></i>Update Vendor
                        </button>
                        <a href="{{ route('vendors.my') }}"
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
                    <i class="bi bi-graph-up-arrow me-2" style="color:#e94560;"></i>Profile Snapshot
                </h6>
            </div>
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid #f0f0f0;">
                    <span style="font-size:13px;color:#888;">Status</span>
                    @if($vendor->status == 'approved')
                        <span style="background:rgba(25,135,84,0.1);color:#198754;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">✓ Approved</span>
                    @elseif($vendor->status == 'pending')
                        <span style="background:rgba(255,193,7,0.15);color:#997404;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">⏳ Pending</span>
                    @else
                        <span style="background:rgba(220,53,69,0.1);color:#dc3545;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">✗ Rejected</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="border-bottom:1px solid #f0f0f0;">
                    <span style="font-size:13px;color:#888;">Rating</span>
                    <span style="font-size:14px;font-weight:700;"><i class="bi bi-star-fill text-warning me-1"></i>{{ $vendor->rating ?: '5.0' }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span style="font-size:13px;color:#888;">Events Completed</span>
                    <span style="font-size:14px;font-weight:700;">{{ $vendor->events_completed ?? 0 }}</span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4" style="border-radius:20px;">
            <div class="p-4">
                <h6 class="fw-bold mb-3" style="font-size:14px;">
                    <i class="bi bi-lightbulb me-2" style="color:#e94560;"></i>Tips to Get Hired More
                </h6>
                @foreach(['Add a clear, high-quality portfolio image','Keep your starting price competitive','Respond to hire requests quickly','Complete events to build your rating'] as $tip)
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
function previewImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('uploadPrompt').style.display = 'none';
            const p = document.getElementById('imgPreview');
            p.src = e.target.result;
            p.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
