@extends('layouts.app')
@section('title', 'Notifications')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">🔔 Notifications</h4>
        <p class="text-muted mb-0">All your recent updates</p>
    </div>
    @if($notifications->where('read_at', null)->count() > 0)
    <form action="{{ route('notifications.markAllRead') }}" method="POST">
        @csrf
        <button style="background:#fff;color:#e94560;border:2px solid #e94560;
                       padding:8px 18px;border-radius:20px;font-size:13px;font-weight:700;cursor:pointer;">
            Mark all as read
        </button>
    </form>
    @endif
</div>

@if($notifications->count() > 0)
<div class="card border-0 shadow-sm" style="border-radius:20px;">
    <div class="card-body p-2">
        @foreach($notifications as $notification)
        <form action="{{ route('notifications.markRead', $notification) }}" method="POST">
            @csrf
            <button type="submit" style="width:100%;text-align:left;border:none;background:none;
                    display:flex;gap:14px;padding:16px;border-radius:14px;
                    {{ $notification->read_at ? '' : 'background:rgba(233,69,96,0.05);' }}"
                    onmouseover="this.style.background='#f8f9fa'"
                    onmouseout="this.style.background='{{ $notification->read_at ? 'transparent' : 'rgba(233,69,96,0.05)' }}'">
                <div style="width:42px;height:42px;border-radius:50%;flex-shrink:0;
                            background:{{ $notification->read_at ? '#f0f0f0' : 'rgba(233,69,96,0.15)' }};
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi {{ $notification->icon }}"
                       style="color:{{ $notification->read_at ? '#999' : '#e94560' }};font-size:18px;"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold" style="font-size:14px;color:#1a1a2e;">{{ $notification->title }}</div>
                    <div class="text-muted" style="font-size:13px;">{{ $notification->message }}</div>
                    <div class="text-muted" style="font-size:11px;margin-top:3px;">{{ $notification->created_at->diffForHumans() }}</div>
                </div>
                @if(!$notification->read_at)
                <div style="width:8px;height:8px;border-radius:50%;background:#e94560;flex-shrink:0;margin-top:6px;"></div>
                @endif
            </button>
        </form>
        @endforeach
    </div>
</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@else
<div class="text-center py-5">
    <div style="width:100px;height:100px;background:rgba(233,69,96,0.1);
                border-radius:25px;display:flex;align-items:center;
                justify-content:center;margin:0 auto 20px;">
        <i class="bi bi-bell-slash" style="font-size:45px;color:#e94560;"></i>
    </div>
    <h5 class="fw-bold">No notifications yet</h5>
    <p class="text-muted mb-0">We'll let you know when something happens.</p>
</div>
@endif

@endsection
