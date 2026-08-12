<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventHub — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f0f2f5; margin: 0; }

        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 260px; height: 100vh;
            background: linear-gradient(180deg, #0a0a14 0%, #1a1a2e 100%);
            z-index: 1050; display: flex; flex-direction: column; overflow-y: auto;
            transition: transform 0.3s ease;
        }
        .sidebar-brand {
            padding: 25px 25px 20px;
            font-size: 22px; font-weight: 800; color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            text-decoration: none; display: block;
        }
        .sidebar-brand span { color: #e94560; }
        .sidebar-section {
            padding: 20px 15px 5px;
            font-size: 10px; font-weight: 700;
            color: rgba(255,255,255,0.25);
            text-transform: uppercase; letter-spacing: 1.5px;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.55);
            padding: 11px 20px; border-radius: 10px;
            margin: 2px 10px; font-size: 14px; font-weight: 500;
            display: flex; align-items: center; gap: 12px;
            transition: all 0.2s; text-decoration: none;
        }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,0.07); }
        .sidebar .nav-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(233,69,96,0.3), rgba(249,115,22,0.2));
            border-left: 3px solid #e94560;
        }
        .sidebar .nav-link i { font-size: 17px; width: 20px; text-align: center; }
        .sidebar-footer {
            margin-top: auto; padding: 20px 15px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .user-info {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 15px;
            background: rgba(255,255,255,0.05);
            border-radius: 12px; margin-bottom: 12px;
        }
        .user-avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, #e94560, #f97316);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 15px; flex-shrink: 0;
        }
        .user-name { color: #fff; font-size: 13px; font-weight: 600; }
        .user-role { font-size: 11px; color: rgba(255,255,255,0.4); text-transform: capitalize; }
        .topbar {
            position: fixed; top: 0; left: 260px; right: 0; height: 65px;
            background: #fff; border-bottom: 1px solid #eee;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 30px; z-index: 999;
            box-shadow: 0 1px 10px rgba(0,0,0,0.05);
            transition: left 0.3s ease;
        }
        .topbar-title { font-size: 18px; font-weight: 700; color: #1a1a2e; }
        .topbar-right { display: flex; align-items: center; gap: 15px; }
        .topbar-badge {
            background: linear-gradient(135deg, #e94560, #f97316);
            color: #fff; padding: 4px 12px; border-radius: 20px;
            font-size: 12px; font-weight: 600; text-transform: capitalize;
        }
        .main-content {
            margin-left: 260px; margin-top: 65px;
            padding: 30px; min-height: calc(100vh - 65px);
            transition: margin-left 0.3s ease;
        }
        .alert { border-radius: 12px; border: none; }
        .btn-logout {
            background: rgba(233,69,96,0.1); color: #e94560;
            border: none; padding: 9px 15px; border-radius: 10px;
            font-size: 13px; font-weight: 600; width: 100%; transition: all 0.2s;
        }
        .btn-logout:hover { background: #e94560; color: #fff; }

        /* Hamburger toggle button - hidden on desktop */
        .sidebar-toggle {
            display: none;
            background: none; border: none;
            font-size: 22px; color: #1a1a2e;
            padding: 6px 10px; cursor: pointer;
            border-radius: 8px;
        }
        .sidebar-toggle:hover { background: #f0f2f5; }

        /* Backdrop overlay for mobile when sidebar is open */
        .sidebar-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 1040;
        }
        .sidebar-backdrop.show { display: block; }

        /* ===== Mobile responsive rules ===== */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 0 0 40px rgba(0,0,0,0.3);
            }
            .topbar {
                left: 0;
                padding: 0 15px;
            }
            .main-content {
                margin-left: 0;
                padding: 18px;
            }
            .sidebar-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .topbar-title {
                font-size: 16px;
            }
        }

        @media (max-width: 575.98px) {
            .topbar {
                padding: 0 10px;
                gap: 8px;
            }
            .topbar-right {
                gap: 8px;
            }
            .topbar-right span[style*="font-size:14px"] {
                display: none; /* hide full name on very small screens, badge stays */
            }
            .main-content {
                padding: 14px;
            }
            #chatWidget {
                bottom: 15px !important;
                right: 15px !important;
            }
            #chatBox {
                width: calc(100vw - 30px) !important;
                right: -5px !important;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

@auth
{{-- Sidebar backdrop (mobile only) --}}
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

{{-- Sidebar --}}
<div class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        Event<span>Hub</span>
    </a>

    <nav class="mt-2">
        <div class="sidebar-section">Main</div>
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        @if(auth()->check() && auth()->user()->role === 'admin')
            <div class="sidebar-section">Admin</div>
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i> Admin Panel
            </a>
            <a href="{{ route('admin.events') }}" class="nav-link">
                <i class="bi bi-calendar-event"></i> All Events
            </a>
            <a href="{{ route('admin.users') }}" class="nav-link">
                <i class="bi bi-people"></i> Manage Users
            </a>
            <a href="{{ route('admin.vendors') }}" class="nav-link">
                <i class="bi bi-shop"></i> Manage Vendors
            </a>
            <a href="{{ route('admin.venues') }}" class="nav-link">
                <i class="bi bi-building"></i> Manage Venues
            </a>
        @endif

        @if(auth()->check() && auth()->user()->role === 'organizer')
            <div class="sidebar-section">Organizer</div>
            <a href="{{ route('events.index') }}"
               class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i> My Events
            </a>
            <a href="{{ route('events.create') }}" class="nav-link">
                <i class="bi bi-plus-circle"></i> Create Event
            </a>
            <a href="{{ route('attendance.scan') }}" class="nav-link">
                <i class="bi bi-qr-code-scan"></i> Scan QR
            </a>
        @endif

        @if(auth()->check() && auth()->user()->role === 'attendee')
            <div class="sidebar-section">Attendee</div>
            <a href="{{ route('events.browse') }}"
               class="nav-link {{ request()->routeIs('events.browse') ? 'active' : '' }}">
                <i class="bi bi-search"></i> Browse Events
            </a>
            <a href="{{ route('booking.index') }}"
               class="nav-link {{ request()->routeIs('booking.*') ? 'active' : '' }}">
                <i class="bi bi-ticket-perforated"></i> My Bookings
            </a>
            <a href="{{ route('packages.mine') }}" class="nav-link {{ request()->routeIs('packages.mine') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> My Packages
            </a>
        @endif
        @if(!auth()->check() || auth()->user()->role !== 'admin')
        <div class="sidebar-section">Marketplace</div>
        <a href="{{ route('vendors.index') }}" class="nav-link">
        <i class="bi bi-shop"></i> Vendors
        </a>
        <a href="{{ route('vendors.my') }}" class="nav-link {{ request()->routeIs('vendors.my') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i> My Vendor Listings
        </a>
        <a href="{{ route('venues.index') }}" class="nav-link">
        <i class="bi bi-building"></i> Venues
        </a>
        <a href="{{ route('venues.my') }}" class="nav-link {{ request()->routeIs('venues.my') ? 'active' : '' }}">
        <i class="bi bi-building-gear"></i> My Venue Listings
        </a>
        @if(!auth()->check() || auth()->user()->role !== 'organizer')
        <a href="{{ route('packages.index') }}" class="nav-link">
        <i class="bi bi-box"></i> Packages
        </a>
        @endif
        <a href="{{ route('ai.planner') }}" class="nav-link">
        <i class="bi bi-stars"></i> AI Planner
        </a>
        <a href="{{ route('budget.planner') }}" class="nav-link {{ request()->routeIs('budget.*') ? 'active' : '' }}">
        <i class="bi bi-cash-coin"></i> Budget Planner
        </a>
        <a href="{{ route('event-bookings.my') }}" class="nav-link {{ request()->routeIs('event-bookings.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> My Event Bookings
        </a>
        <a href="{{ route('wishlist.index') }}" class="nav-link {{ request()->routeIs('wishlist.*') ? 'active' : '' }}">
            <i class="bi bi-heart"></i> My Wishlist
        </a>
        @endif

        <div class="sidebar-section">Account</div>
        <a href="{{ route('profile.edit') }}" class="nav-link">
            <i class="bi bi-person-circle"></i> My Profile
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn-logout">
                <i class="bi bi-box-arrow-left me-2"></i>Logout
            </button>
        </form>
    </div>
</div>

{{-- Topbar --}}
<div class="topbar">
    <div class="d-flex align-items-center" style="gap:10px;">
        <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle menu">
            <i class="bi bi-list"></i>
        </button>
        <div class="topbar-title">@yield('title', 'Dashboard')</div>
    </div>
    <div class="topbar-right">
        @if(auth()->check() && auth()->user()->role === 'attendee')
            <a href="{{ route('events.browse') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="bi bi-search"></i> <span class="d-none d-sm-inline">Browse Events</span>
            </a>
        @endif

        @auth
        @php
            $recentNotifications = auth()->user()->appNotifications()->take(6)->get();
            $unreadCount = auth()->user()->unreadNotificationsCount();
        @endphp
        <div class="dropdown">
            <button class="btn btn-sm position-relative" data-bs-toggle="dropdown" aria-expanded="false"
                    style="background:#f8f9fa;border:none;width:38px;height:38px;border-radius:50%;">
                <i class="bi bi-bell" style="font-size:16px;color:#333;"></i>
                @if($unreadCount > 0)
                <span style="position:absolute;top:2px;right:2px;background:#e94560;color:#fff;
                             width:16px;height:16px;border-radius:50%;font-size:9px;
                             display:flex;align-items:center;justify-content:center;font-weight:700;">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0"
                 style="width:340px;border-radius:16px;overflow:hidden;">
                <div class="d-flex justify-content-between align-items-center p-3" style="border-bottom:1px solid #f0f0f0;">
                    <span class="fw-bold" style="font-size:14px;">Notifications</span>
                    <a href="{{ route('notifications.index') }}" style="font-size:12px;color:#e94560;text-decoration:none;font-weight:600;">View All</a>
                </div>
                <div style="max-height:340px;overflow-y:auto;">
                    @forelse($recentNotifications as $notification)
                    <form action="{{ route('notifications.markRead', $notification) }}" method="POST">
                        @csrf
                        <button type="submit" style="width:100%;text-align:left;border:none;
                                background:{{ $notification->read_at ? '#fff' : 'rgba(233,69,96,0.05)' }};
                                display:flex;gap:10px;padding:12px 16px;border-bottom:1px solid #f8f8f8;">
                            <div style="width:34px;height:34px;border-radius:50%;flex-shrink:0;
                                        background:{{ $notification->read_at ? '#f0f0f0' : 'rgba(233,69,96,0.15)' }};
                                        display:flex;align-items:center;justify-content:center;">
                                <i class="bi {{ $notification->icon }}"
                                   style="color:{{ $notification->read_at ? '#999' : '#e94560' }};font-size:14px;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold" style="font-size:12.5px;color:#1a1a2e;">{{ $notification->title }}</div>
                                <div class="text-muted" style="font-size:11.5px;">{{ Str::limit($notification->message, 50) }}</div>
                                <div class="text-muted" style="font-size:10px;">{{ $notification->created_at->diffForHumans() }}</div>
                            </div>
                        </button>
                    </form>
                    @empty
                    <div class="text-center text-muted py-4" style="font-size:13px;">
                        <i class="bi bi-bell-slash d-block mb-2" style="font-size:24px;"></i>
                        No notifications yet
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endauth

        <span class="topbar-badge">{{ auth()->user()->role }}</span>
        <span style="font-size:14px;font-weight:600;color:#333;">{{ auth()->user()->name }}</span>
    </div>
</div>

{{-- Main Content --}}
<div class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</div>

{{-- AI Chatbot Widget --}}
<div id="chatWidget" style="position:fixed;bottom:25px;right:25px;z-index:9999;">
    <button onclick="toggleChat()"
            style="width:55px;height:55px;border-radius:50%;border:none;
                   background:linear-gradient(135deg,#e94560,#f97316);
                   color:#fff;font-size:22px;cursor:pointer;
                   box-shadow:0 8px 25px rgba(233,69,96,0.4);">
        <i class="bi bi-stars" id="chatIcon"></i>
    </button>
    <div id="chatBox" class="d-none"
         style="width:320px;position:absolute;bottom:65px;right:0;
                border-radius:20px;overflow:hidden;
                box-shadow:0 20px 60px rgba(0,0,0,0.2);">
        <div style="background:linear-gradient(135deg,#1a1a2e,#e94560);padding:18px 20px;">
            <div style="color:#fff;font-weight:700;font-size:15px;">
                <i class="bi bi-stars me-2"></i>EventHub AI
            </div>
            <div style="color:rgba(255,255,255,0.6);font-size:12px;margin-top:3px;">
                Ask me anything about events!
            </div>
        </div>
        <div id="chatMessages"
             style="height:280px;overflow-y:auto;padding:15px;background:#f8f9fa;">
            <div class="d-flex mb-3">
                <div style="background:#fff;border-radius:12px;padding:10px 14px;
                            font-size:13px;max-width:85%;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                    👋 Hi! I'm EventHub AI. How can I help you today?
                </div>
            </div>
        </div>
        <div style="padding:12px;background:#fff;border-top:1px solid #eee;display:flex;gap:8px;">
            <input type="text" id="chatInput"
                   style="flex:1;border:2px solid #eee;border-radius:10px;
                          padding:9px 14px;font-size:13px;outline:none;"
                   placeholder="Type a message..."
                   onkeypress="if(event.key==='Enter') sendMessage()"
                   onfocus="this.style.borderColor='#e94560'"
                   onblur="this.style.borderColor='#eee'">
            <button onclick="sendMessage()"
                    style="background:linear-gradient(135deg,#e94560,#f97316);
                           color:#fff;border:none;border-radius:10px;
                           padding:9px 16px;cursor:pointer;">
                <i class="bi bi-send"></i>
            </button>
        </div>
    </div>
</div>

@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleChat() {
    document.getElementById('chatBox').classList.toggle('d-none');
}
function sendMessage() {
    const input = document.getElementById('chatInput');
    const message = input.value.trim();
    if (!message) return;
    appendMessage(message, 'user');
    input.value = '';
    appendMessage('...', 'bot', 'loadingMsg');
    fetch('{{ route("ai.chatbot") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ message })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('loadingMsg')?.remove();
        appendMessage(data.reply, 'bot');
    })
    .catch(() => {
        document.getElementById('loadingMsg')?.remove();
        appendMessage('Sorry, something went wrong!', 'bot');
    });
}
function appendMessage(text, sender, id = '') {
    const messages = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = 'd-flex mb-2 ' + (sender === 'user' ? 'justify-content-end' : '');
    if (id) div.id = id;
    div.innerHTML = sender === 'user'
        ? `<div style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;border-radius:12px;padding:9px 14px;font-size:13px;max-width:85%;">${text}</div>`
        : `<div style="background:#fff;border-radius:12px;padding:9px 14px;font-size:13px;max-width:85%;box-shadow:0 2px 8px rgba(0,0,0,0.08);">${text}</div>`;
    messages.appendChild(div);
    messages.scrollTop = messages.scrollHeight;
}

// ===== Sidebar toggle (mobile) =====
function toggleSidebar() {
    document.getElementById('sidebar')?.classList.toggle('show');
    document.getElementById('sidebarBackdrop')?.classList.toggle('show');
}

// Close sidebar automatically when a nav link is tapped on mobile
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;
    sidebar.querySelectorAll('.nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 991.98) {
                sidebar.classList.remove('show');
                document.getElementById('sidebarBackdrop')?.classList.remove('show');
            }
        });
    });
    // Close sidebar if window is resized back to desktop while open
    window.addEventListener('resize', function () {
        if (window.innerWidth > 991.98) {
            sidebar.classList.remove('show');
            document.getElementById('sidebarBackdrop')?.classList.remove('show');
        }
    });
});
</script>
@stack('scripts')
</body>
</html>