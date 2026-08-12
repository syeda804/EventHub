@extends('layouts.app')
@section('title', 'My Profile')

@section('content')

<div class="row g-4">

    {{-- Left: Profile Info --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-center" style="border-radius:20px;overflow:hidden;">

            {{-- Cover --}}
            <div style="height:100px;background:linear-gradient(135deg,#1a1a2e,#e94560);"></div>

            {{-- Avatar --}}
            <div style="margin-top:-45px;margin-bottom:15px;">
                <div style="width:90px;height:90px;
                            background:linear-gradient(135deg,#e94560,#f97316);
                            border-radius:50%;border:4px solid #fff;
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto;font-size:36px;font-weight:800;color:#fff;
                            box-shadow:0 8px 25px rgba(233,69,96,0.3);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>

            <div class="px-4 pb-4">
                <h5 class="fw-bold mb-1">{{ auth()->user()->name }}</h5>
                <p class="text-muted small mb-3">{{ auth()->user()->email }}</p>
                <span style="background:linear-gradient(135deg,rgba(233,69,96,0.1),rgba(249,115,22,0.1));
                             border:1px solid rgba(233,69,96,0.2);color:#e94560;
                             padding:5px 18px;border-radius:20px;font-size:12px;font-weight:700;
                             text-transform:uppercase;letter-spacing:1px;">
                    {{ auth()->user()->role }}
                </span>

                <hr class="my-4">

                <div class="d-flex flex-column gap-3 text-start">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:38px;height:38px;background:#f8f9fa;border-radius:10px;
                                    display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-person text-muted"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#999;">Full Name</div>
                            <div class="fw-semibold" style="font-size:14px;">{{ auth()->user()->name }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:38px;height:38px;background:#f8f9fa;border-radius:10px;
                                    display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-envelope text-muted"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#999;">Email</div>
                            <div class="fw-semibold" style="font-size:14px;">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:38px;height:38px;background:#f8f9fa;border-radius:10px;
                                    display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-calendar text-muted"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;color:#999;">Member Since</div>
                            <div class="fw-semibold" style="font-size:14px;">
                                {{ auth()->user()->created_at->format('M Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right: Forms --}}
    <div class="col-lg-8">

        @if(session('status') === 'profile-updated')
            <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
                <i class="bi bi-check-circle me-2"></i>Profile updated successfully!
            </div>
        @endif

        @if(session('status') === 'password-updated')
            <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
                <i class="bi bi-check-circle me-2"></i>Password updated successfully!
            </div>
        @endif

        {{-- Update Profile --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-1">Update Profile</h6>
                <p class="text-muted small mb-4">Update your name and email address</p>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Full Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', auth()->user()->name) }}"
                               style="border-radius:10px;border:2px solid #eee;padding:12px 16px;"
                               required>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;">Email Address</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', auth()->user()->email) }}"
                               style="border-radius:10px;border:2px solid #eee;padding:12px 16px;"
                               required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit"
                            style="background:linear-gradient(135deg,#e94560,#f97316);
                                   color:#fff;border:none;padding:12px 30px;
                                   border-radius:10px;font-weight:700;font-size:14px;
                                   cursor:pointer;">
                        <i class="bi bi-check-circle me-2"></i>Save Changes
                    </button>
                </form>
            </div>
        </div>

        {{-- Update Password --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-1">Update Password</h6>
                <p class="text-muted small mb-4">Ensure your account uses a strong password</p>

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">Current Password</label>
                        <input type="password" name="current_password" class="form-control"
                               style="border-radius:10px;border:2px solid #eee;padding:12px 16px;"
                               placeholder="••••••••">
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">New Password</label>
                        <input type="password" name="password" class="form-control"
                               style="border-radius:10px;border:2px solid #eee;padding:12px 16px;"
                               placeholder="••••••••">
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:13px;">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control"
                               style="border-radius:10px;border:2px solid #eee;padding:12px 16px;"
                               placeholder="••••••••">
                    </div>

                    <button type="submit"
                            style="background:#1a1a2e;color:#fff;border:none;
                                   padding:12px 30px;border-radius:10px;
                                   font-weight:700;font-size:14px;cursor:pointer;">
                        <i class="bi bi-lock me-2"></i>Update Password
                    </button>
                </form>
            </div>
        </div>

        {{-- Delete Account --}}
        <div class="card border-0 shadow-sm" style="border-radius:20px;border:1px solid rgba(220,53,69,0.2) !important;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-1 text-danger">Delete Account</h6>
                <p class="text-muted small mb-4">
                    Once deleted, all data will be permanently removed. This action cannot be undone.
                </p>

                <button type="button"
                        style="background:rgba(220,53,69,0.1);color:#dc3545;
                               border:2px solid rgba(220,53,69,0.3);padding:11px 25px;
                               border-radius:10px;font-weight:700;font-size:14px;cursor:pointer;"
                        data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="bi bi-trash me-2"></i>Delete My Account
                </button>
            </div>
        </div>

    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px;border:none;">
            <div class="modal-body p-5 text-center">
                <div style="width:70px;height:70px;background:rgba(220,53,69,0.1);
                            border-radius:50%;display:flex;align-items:center;
                            justify-content:center;margin:0 auto 20px;">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size:30px;"></i>
                </div>
                <h5 class="fw-bold mb-2">Delete Account?</h5>
                <p class="text-muted mb-4">
                    Are you sure you want to delete your account? All data will be permanently removed.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control"
                               style="border-radius:10px;border:2px solid #eee;padding:12px 16px;"
                               placeholder="Enter your password to confirm">
                    </div>
                    <div class="d-flex gap-3 justify-content-center">
                        <button type="button" class="btn btn-light px-4 rounded-pill"
                                data-bs-dismiss="modal">Cancel</button>
                        <button type="submit"
                                style="background:#dc3545;color:#fff;border:none;
                                       padding:10px 30px;border-radius:50px;
                                       font-weight:700;cursor:pointer;">
                            Delete Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection