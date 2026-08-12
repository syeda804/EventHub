@extends('layouts.app')
@section('title', 'Manage Users')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Manage Users</h4>
        <p class="text-muted mb-0">View and manage all registered users</p>
    </div>
    <a href="{{ route('admin.dashboard') }}"
       style="background:#f8f9fa;color:#333;border:2px solid #eee;
              padding:10px 20px;border-radius:50px;text-decoration:none;
              font-size:14px;font-weight:600;">
        <i class="bi bi-arrow-left me-2"></i>Dashboard
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
@endif

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-primary">{{ $users->count() }}</div>
            <div class="text-muted small">Total Users</div>
            <div style="height:3px;background:linear-gradient(135deg,#0d6efd,#6610f2);margin-top:10px;"></div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-success">
                {{ $users->where('role','organizer')->count() }}
            </div>
            <div class="text-muted small">Organizers</div>
            <div style="height:3px;background:linear-gradient(135deg,#198754,#20c997);margin-top:10px;"></div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="card border-0 shadow-sm p-3 text-center" style="border-radius:16px;overflow:hidden;">
            <div class="fs-3 fw-bold text-warning">
                {{ $users->where('role','attendee')->count() }}
            </div>
            <div class="text-muted small">Attendees</div>
            <div style="height:3px;background:linear-gradient(135deg,#ffc107,#fd7e14);margin-top:10px;"></div>
        </div>
    </div>
</div>

{{-- Users Table --}}
<div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;">
    <div class="card-header border-0 p-4" style="background:#fff;">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text border-0 bg-light">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control border-0 bg-light"
                           placeholder="Search users..." onkeyup="filterUsers()">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 bg-light" id="roleFilter" onchange="filterUsers()">
                    <option value="">All Roles</option>
                    <option value="admin">Admin</option>
                    <option value="organizer">Organizer</option>
                    <option value="attendee">Attendee</option>
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:#f8f9fa;">
                <tr>
                    <th class="px-4 py-3 text-muted small fw-semibold">#</th>
                    <th class="py-3 text-muted small fw-semibold">User</th>
                    <th class="py-3 text-muted small fw-semibold">Email</th>
                    <th class="py-3 text-muted small fw-semibold">Role</th>
                    <th class="py-3 text-muted small fw-semibold">Joined</th>
                    <th class="py-3 text-muted small fw-semibold">Change Role</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr style="border-bottom:1px solid #f5f5f5;" class="user-row"
                    data-role="{{ $user->role }}"
                    data-name="{{ strtolower($user->name) }}">
                    <td class="px-4 py-3 text-muted small">{{ $loop->iteration }}</td>
                    <td class="py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:42px;height:42px;
                                        background:linear-gradient(135deg,#e94560,#f97316);
                                        border-radius:12px;display:flex;align-items:center;
                                        justify-content:center;color:#fff;font-weight:800;
                                        font-size:16px;flex-shrink:0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:14px;">
                                    {{ $user->name }}
                                    @if($user->id === auth()->id())
                                        <span style="background:rgba(13,110,253,0.1);color:#0d6efd;
                                                     padding:2px 8px;border-radius:10px;
                                                     font-size:10px;font-weight:700;margin-left:5px;">
                                            You
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 text-muted" style="font-size:13px;">{{ $user->email }}</td>
                    <td class="py-3">
                        @if($user->role == 'admin')
                            <span style="background:rgba(220,53,69,0.1);color:#dc3545;
                                         border:1px solid rgba(220,53,69,0.3);
                                         padding:4px 14px;border-radius:20px;
                                         font-size:11px;font-weight:700;">
                                🛡️ Admin
                            </span>
                        @elseif($user->role == 'organizer')
                            <span style="background:rgba(13,110,253,0.1);color:#0d6efd;
                                         border:1px solid rgba(13,110,253,0.3);
                                         padding:4px 14px;border-radius:20px;
                                         font-size:11px;font-weight:700;">
                                🎪 Organizer
                            </span>
                        @else
                            <span style="background:rgba(25,135,84,0.1);color:#198754;
                                         border:1px solid rgba(25,135,84,0.3);
                                         padding:4px 14px;border-radius:20px;
                                         font-size:11px;font-weight:700;">
                                🎟️ Attendee
                            </span>
                        @endif
                    </td>
                    <td class="py-3 text-muted" style="font-size:13px;">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="py-3">
                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.role', $user) }}"
                                  method="POST" class="d-flex gap-2 align-items-center">
                                @csrf
                                <select name="role" class="form-select form-select-sm"
                                        style="width:130px;border-radius:8px;
                                               border:2px solid #eee;font-size:13px;
                                               padding:6px 10px;">
                                    <option value="attendee" {{ $user->role == 'attendee' ? 'selected' : '' }}>
                                        Attendee
                                    </option>
                                    <option value="organizer" {{ $user->role == 'organizer' ? 'selected' : '' }}>
                                        Organizer
                                    </option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>
                                </select>
                                <button style="background:linear-gradient(135deg,#e94560,#f97316);
                                               color:#fff;border:none;padding:7px 16px;
                                               border-radius:8px;font-size:12px;
                                               font-weight:700;cursor:pointer;">
                                    Update
                                </button>
                            </form>
                        @else
                            <span style="color:#ccc;font-size:13px;">— That's you!</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
function filterUsers() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const role   = document.getElementById('roleFilter').value.toLowerCase();
    document.querySelectorAll('.user-row').forEach(row => {
        const name      = row.dataset.name;
        const userRole  = row.dataset.role;
        const matchName = name.includes(search);
        const matchRole = !role || userRole === role;
        row.style.display = matchName && matchRole ? '' : 'none';
    });
}
</script>
@endpush

@endsection