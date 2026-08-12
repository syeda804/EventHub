<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — EventHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #111; min-height: 100vh; display: flex; flex-direction: column; }

        /* Navbar */
        .top-nav {
            padding: 20px 40px;
            display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .brand { font-size: 24px; font-weight: 900; color: #fff; text-decoration: none; }
        .brand b { color: #e94560; }

        /* Main */
        .login-wrapper {
            flex: 1; display: flex;
        }

        /* Left Panel */
        .left-panel {
            width: 55%;
            position: relative; overflow: hidden;
        }
        .left-panel img {
            width: 100%; height: 100%;
            object-fit: cover;
        }
        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(233,69,96,0.3) 100%);
            z-index: 1;
        }
        .left-content {
            position: absolute; inset: 0; z-index: 2;
            display: flex; flex-direction: column;
            justify-content: center; padding: 60px;
        }
        .left-content h2 {
            font-size: 52px; font-weight: 900;
            line-height: 1.1; margin-bottom: 20px;
        }
        .left-content h2 span { color: #e94560; }
        .left-content p {
            color: rgba(255,255,255,0.6);
            font-size: 16px; line-height: 1.8;
            margin-bottom: 40px; max-width: 450px;
        }
        .feature-list { list-style: none; padding: 0; }
        .feature-list li {
            display: flex; align-items: center; gap: 12px;
            color: rgba(255,255,255,0.7); font-size: 15px;
            margin-bottom: 15px;
        }
        .feature-list li .icon {
            width: 36px; height: 36px;
            background: rgba(233,69,96,0.2);
            border: 1px solid rgba(233,69,96,0.3);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #e94560; font-size: 16px; flex-shrink: 0;
        }

        /* Right Panel */
        .right-panel {
            width: 45%;
            background: #0d0d0d;
            display: flex; align-items: center; justify-content: center;
            padding: 60px 50px;
        }
        .login-box { width: 100%; max-width: 420px; }
        .login-box h3 {
            font-size: 32px; font-weight: 800;
            color: #fff; margin-bottom: 8px;
        }
        .login-box .subtitle {
            color: rgba(255,255,255,0.4);
            font-size: 14px; margin-bottom: 40px;
        }

        .form-group { margin-bottom: 22px; }
        .form-group label {
            display: block; color: rgba(255,255,255,0.6);
            font-size: 13px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 10px;
        }
        .form-control {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
            color: #fff !important; padding: 14px 18px;
            border-radius: 6px; font-size: 15px;
            transition: all 0.3s; width: 100%;
        }
        .form-control:focus {
            border-color: #e94560 !important;
            box-shadow: 0 0 0 3px rgba(233,69,96,0.15) !important;
            background: rgba(233,69,96,0.05) !important;
            outline: none;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.25) !important; }

        .btn-login {
            background: #e94560; color: #fff;
            border: none; padding: 16px;
            border-radius: 6px; font-size: 15px;
            font-weight: 700; width: 100%;
            text-transform: uppercase; letter-spacing: 1px;
            cursor: pointer; transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(233,69,96,0.3);
        }
        .btn-login:hover {
            background: #c73652;
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(233,69,96,0.4);
        }

        .divider {
            text-align: center; color: rgba(255,255,255,0.2);
            font-size: 13px; margin: 25px 0;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute; top: 50%;
            width: 44%; height: 1px;
            background: rgba(255,255,255,0.08);
        }
        .divider::before { left: 0; }
        .divider::after { right: 0; }

        .register-link {
            text-align: center; margin-top: 25px;
            color: rgba(255,255,255,0.4); font-size: 14px;
        }
        .register-link a {
            color: #e94560; font-weight: 600;
            text-decoration: none;
        }
        .register-link a:hover { text-decoration: underline; }

        .alert-danger {
            background: rgba(233,69,96,0.1);
            border: 1px solid rgba(233,69,96,0.3);
            color: #ff8a9b; border-radius: 6px;
            padding: 12px 16px; margin-bottom: 25px;
            font-size: 14px;
        }

        .back-link {
            text-align: center; margin-top: 20px;
        }
        .back-link a {
            color: rgba(255,255,255,0.3); font-size: 13px;
            text-decoration: none; transition: color 0.3s;
        }
        .back-link a:hover { color: #e94560; }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 40px 25px; }
        }
    </style>
</head>
<body>

{{-- Top Nav --}}
<div class="top-nav">
    <a href="{{ url('/') }}" class="brand">Event<b>Hub</b></a>
    <div style="color:rgba(255,255,255,0.4); font-size:13px;">
        Don't have an account?
        <a href="{{ route('register') }}"
           style="color:#e94560; font-weight:600; text-decoration:none; margin-left:8px;">
            Register Now
        </a>
    </div>
</div>

<div class="login-wrapper">

    {{-- Left Panel --}}
    <div class="left-panel">
        <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=1200&h=900&fit=crop" alt="Events">
        <div class="left-content">
            <h2>Welcome <br>Back to <br><span>EventHub!</span></h2>
            <p>Sign in to discover amazing events, manage your bookings, and connect with thousands of attendees across Pakistan.</p>
            <ul class="feature-list">
                <li>
                    <span class="icon"><i class="bi bi-ticket-perforated"></i></span>
                    Smart QR Code Ticketing
                </li>
                <li>
                    <span class="icon"><i class="bi bi-stars"></i></span>
                    AI-Powered Event Assistant
                </li>
                <li>
                    <span class="icon"><i class="bi bi-shield-check"></i></span>
                    Secure Stripe Payments
                </li>
                <li>
                    <span class="icon"><i class="bi bi-graph-up"></i></span>
                    Real-time Analytics Dashboard
                </li>
            </ul>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="right-panel">
        <div class="login-box">
            <h3>Sign In</h3>
            <p class="subtitle">Enter your credentials to access your account</p>

            @if($errors->any())
                <div class="alert-danger">
                    @foreach($errors->all() as $error)
                        <div><i class="bi bi-exclamation-circle me-2"></i>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}"
                           placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="remember"
                               style="accent-color:#e94560; width:16px; height:16px;">
                        <span style="color:rgba(255,255,255,0.4); font-size:13px;">Remember me</span>
                    </label>
                </div>
                <button type="submit" class="btn-login">
                    Sign In <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="divider">or</div>

            <div class="register-link">
                New to EventHub?
                <a href="{{ route('register') }}">Create free account</a>
            </div>

            <div class="back-link">
                <a href="{{ url('/') }}">
                    <i class="bi bi-arrow-left me-1"></i> Back to Home
                </a>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>