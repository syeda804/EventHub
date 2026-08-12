<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — EventHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #111; min-height: 100vh; display: flex; flex-direction: column; }

        .top-nav {
            padding: 20px 40px;
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .brand { font-size: 24px; font-weight: 900; color: #fff; text-decoration: none; }
        .brand b { color: #e94560; }

        .register-wrapper { flex: 1; display: flex; }

        .left-panel {
            width: 45%; position: relative; overflow: hidden;
        }
        .left-panel img { width: 100%; height: 100%; object-fit: cover; }
        .left-panel::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.85) 0%, rgba(233,69,96,0.25) 100%);
            z-index: 1;
        }
        .left-content {
            position: absolute; inset: 0; z-index: 2;
            display: flex; flex-direction: column;
            justify-content: center; padding: 60px;
        }
        .left-content h2 {
            font-size: 46px; font-weight: 900;
            line-height: 1.1; margin-bottom: 20px;
        }
        .left-content h2 span { color: #e94560; }
        .left-content p {
            color: rgba(255,255,255,0.55); font-size: 15px;
            line-height: 1.8; margin-bottom: 35px;
        }
        .role-info-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px; padding: 20px;
            margin-bottom: 15px;
        }
        .role-info-card h6 { color: #fff; font-weight: 700; margin-bottom: 5px; font-size: 15px; }
        .role-info-card p { color: rgba(255,255,255,0.4); font-size: 13px; margin: 0; }

        .right-panel {
            width: 55%; background: #0d0d0d;
            display: flex; align-items: center; justify-content: center;
            padding: 50px;
        }
        .register-box { width: 100%; max-width: 500px; }
        .register-box h3 {
            font-size: 30px; font-weight: 800;
            color: #fff; margin-bottom: 8px;
        }
        .register-box .subtitle {
            color: rgba(255,255,255,0.4); font-size: 14px; margin-bottom: 35px;
        }

        .form-group { margin-bottom: 18px; }
        .form-group label {
            display: block; color: rgba(255,255,255,0.6);
            font-size: 12px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: #fff !important; padding: 13px 18px;
            border-radius: 6px; font-size: 14px;
            transition: all 0.3s; width: 100%;
        }
        .form-control:focus, .form-select:focus {
            border-color: #e94560 !important;
            box-shadow: 0 0 0 3px rgba(233,69,96,0.15) !important;
            outline: none;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.25) !important; }
        .form-select option { background: #1a1a1a; color: #fff; }

        /* Role Cards */
        .role-cards { display: flex; gap: 12px; margin-bottom: 20px; }
        .role-card {
            flex: 1; border: 2px solid rgba(255,255,255,0.08);
            border-radius: 10px; padding: 16px;
            cursor: pointer; transition: all 0.3s;
            text-align: center;
        }
        .role-card:hover { border-color: rgba(233,69,96,0.4); }
        .role-card.selected {
            border-color: #e94560;
            background: rgba(233,69,96,0.08);
        }
        .role-card input { display: none; }
        .role-card .emoji { font-size: 28px; margin-bottom: 8px; }
        .role-card .role-name { font-size: 13px; font-weight: 700; color: #fff; }
        .role-card .role-desc { font-size: 11px; color: rgba(255,255,255,0.35); margin-top: 4px; }

        .btn-register {
            background: #e94560; color: #fff;
            border: none; padding: 16px;
            border-radius: 6px; font-size: 15px;
            font-weight: 700; width: 100%;
            text-transform: uppercase; letter-spacing: 1px;
            cursor: pointer; transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(233,69,96,0.3);
        }
        .btn-register:hover {
            background: #c73652; transform: translateY(-2px);
        }

        .alert-danger {
            background: rgba(233,69,96,0.1);
            border: 1px solid rgba(233,69,96,0.3);
            color: #ff8a9b; border-radius: 6px;
            padding: 12px 16px; margin-bottom: 20px; font-size: 14px;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 30px 20px; }
        }
    </style>
</head>
<body>

{{-- Top Nav --}}
<div class="top-nav">
    <a href="{{ url('/') }}" class="brand">Event<b>Hub</b></a>
    <div style="color:rgba(255,255,255,0.4); font-size:13px;">
        Already have an account?
        <a href="{{ route('login') }}"
           style="color:#e94560; font-weight:600; text-decoration:none; margin-left:8px;">
            Sign In
        </a>
    </div>
</div>

<div class="register-wrapper">

    {{-- Left Panel --}}
    <div class="left-panel">
        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&h=900&fit=crop" alt="Events">
        <div class="left-content">
            <h2>Join <span>EventHub</span><br>Today!</h2>
            <p>Create your free account and start discovering or organizing amazing events across Pakistan.</p>
            <div class="role-info-card">
                <h6>🎟️ As an Attendee</h6>
                <p>Browse events, book tickets, get QR codes and attend amazing events</p>
            </div>
            <div class="role-info-card">
                <h6>🎪 As an Organizer</h6>
                <p>Create events, manage attendees, scan QR codes and view analytics</p>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="right-panel">
        <div class="register-box">
            <h3>Create Account</h3>
            <p class="subtitle">Fill in your details to get started for free</p>

            @if($errors->any())
                <div class="alert-danger">
                    @foreach($errors->all() as $error)
                        <div><i class="bi bi-exclamation-circle me-2"></i>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Your full name" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}"
                           placeholder="you@example.com" required>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control"
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                </div>

                {{-- Role Selection --}}
                <div class="form-group">
                    <label>Join As</label>
                    <div class="role-cards">
                        <div class="role-card selected" id="attendeeCard"
                             onclick="selectRole('attendee')">
                            <input type="radio" name="role" value="attendee" checked>
                            <div class="emoji">🎟️</div>
                            <div class="role-name">Attendee</div>
                            <div class="role-desc">Book tickets</div>
                        </div>
                        <div class="role-card" id="organizerCard"
                             onclick="selectRole('organizer')">
                            <input type="radio" name="role" value="organizer">
                            <div class="emoji">🎪</div>
                            <div class="role-name">Organizer</div>
                            <div class="role-desc">Create events</div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    Create Free Account <i class="bi bi-arrow-right ms-2"></i>
                </button>

            </form>

            <div style="text-align:center; margin-top:20px; color:rgba(255,255,255,0.4); font-size:14px;">
                Already have an account?
                <a href="{{ route('login') }}"
                   style="color:#e94560; font-weight:600; text-decoration:none;">
                    Sign In
                </a>
            </div>

            <div style="text-align:center; margin-top:15px;">
                <a href="{{ url('/') }}"
                   style="color:rgba(255,255,255,0.2); font-size:13px; text-decoration:none;">
                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                </a>
            </div>

        </div>
    </div>

</div>

<script>
function selectRole(role) {
    document.getElementById('attendeeCard').classList.remove('selected');
    document.getElementById('organizerCard').classList.remove('selected');
    document.querySelector(`[value=${role}]`).checked = true;
    document.getElementById(role + 'Card').classList.add('selected');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>