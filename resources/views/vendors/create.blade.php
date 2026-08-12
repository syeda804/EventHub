@extends('layouts.app')
@section('title', 'Register as Vendor')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('vendors.index') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Register as Vendor</h4>
        <p class="text-muted mb-0 small">List your services on EventHub</p>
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

                <form action="{{ route('vendors.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Business Name *</label>
                        <input type="text" name="business_name" class="form-control"
                               style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                               value="{{ old('business_name') }}" placeholder="Your business name"
                               onfocus="this.style.borderColor='#e94560'"
                               onblur="this.style.borderColor='#eee'">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Category *</label>
                            <select name="category" class="form-select"
                                    style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                    onfocus="this.style.borderColor='#e94560'"
                                    onblur="this.style.borderColor='#eee'">
                                <option value="">Select Category</option>
                                @foreach(['Photography','Catering','Decoration','Sound','Security'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Phone *</label>
                            <input type="text" name="phone" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('phone') }}" placeholder="03XX-XXXXXXX"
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
                                  onblur="this.style.borderColor='#eee'">{{ old('description') }}</textarea>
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
                                    <option value="{{ $city }}" {{ old('city') == $city ? 'selected' : '' }}>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Area / Locality</label>
                            <input type="text" name="area" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('area') }}" placeholder="e.g. DHA, Gulshan"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Location *</label>
                            <input type="text" name="location" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('location') }}" placeholder="Full address"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Starting Price (Rs.) *</label>
                            <input type="number" name="price_from" class="form-control"
                                   style="border:2px solid #eee;border-radius:12px;padding:13px 16px;"
                                   value="{{ old('price_from') }}" min="0"
                                   onfocus="this.style.borderColor='#e94560'"
                                   onblur="this.style.borderColor='#eee'">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;color:#555;text-transform:uppercase;letter-spacing:0.5px;">Portfolio Image</label>
                        <div style="border:2px dashed #eee;border-radius:12px;padding:25px;text-align:center;cursor:pointer;"
                             onclick="document.getElementById('imgInput').click()"
                             onmouseover="this.style.borderColor='#e94560'"
                             onmouseout="this.style.borderColor='#eee'">
                            <div id="uploadPrompt">
                                <i class="bi bi-cloud-upload" style="font-size:30px;color:#ccc;"></i>
                                <div style="font-size:13px;color:#999;margin-top:8px;">Click to upload portfolio image</div>
                            </div>
                            <img id="imgPreview" src="" style="max-height:120px;border-radius:8px;display:none;">
                        </div>
                        <input type="file" id="imgInput" name="portfolio_image" accept="image/*"
                               style="display:none;" onchange="previewImg(this)">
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
                    <i class="bi bi-info-circle me-2" style="color:#e94560;"></i>Why Register?
                </h6>
            </div>
            <div class="p-4">
                @foreach(['Get hired by event organizers','Showcase your portfolio','Receive direct bookings','Build your reputation'] as $benefit)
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