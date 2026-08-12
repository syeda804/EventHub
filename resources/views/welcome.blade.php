<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EventHub — Discover & Book Amazing Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { background: #111; color: #fff; overflow-x: hidden; }

        /* NAVBAR */
        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; padding: 20px 0; transition: all 0.4s; }
        .navbar.scrolled { background: rgba(10,10,10,0.97) !important; backdrop-filter: blur(20px); padding: 12px 0; box-shadow: 0 2px 30px rgba(0,0,0,0.5); }
        .navbar-brand span { font-size: 26px; font-weight: 800; color: #fff; text-decoration: none; }
        .navbar-brand span b { color: #e94560; }
        .nav-item a { color: rgba(255,255,255,0.8) !important; font-weight: 500; font-size: 14px; padding: 8px 15px !important; transition: color 0.3s; text-transform: uppercase; letter-spacing: 0.5px; }
        .nav-item a:hover { color: #e94560 !important; }
        .btn-ticket { background: #e94560; color: #fff !important; padding: 10px 28px !important; border-radius: 4px; font-weight: 600 !important; font-size: 13px !important; text-transform: uppercase !important; letter-spacing: 1px !important; transition: all 0.3s !important; }
        .btn-ticket:hover { background: #c73652 !important; transform: translateY(-2px); }

        /* HERO SLIDER */
        .hero-slider { height: 100vh; position: relative; overflow: hidden; }
        .slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; transition: opacity 1s ease; background-size: cover; background-position: center; }
        .slide.active { opacity: 1; }
        .slide::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.4) 100%); }
        .slide-content { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; width: 90%; max-width: 800px; z-index: 2; }
        .slide-number { display: inline-block; background: #e94560; color: #fff; width: 40px; height: 40px; border-radius: 50%; line-height: 40px; font-weight: 700; font-size: 16px; margin-bottom: 20px; }
        .slide-content h1 { font-size: 70px; font-weight: 900; line-height: 1.1; margin-bottom: 20px; text-shadow: 0 4px 20px rgba(0,0,0,0.5); }
        .slide-content p { font-size: 18px; color: rgba(255,255,255,0.75); margin-bottom: 30px; }
        .countdown { display: flex; justify-content: center; gap: 20px; margin-bottom: 35px; }
        .countdown-box { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 8px; padding: 15px 25px; min-width: 80px; text-align: center; backdrop-filter: blur(10px); }
        .countdown-box .num { font-size: 36px; font-weight: 800; color: #e94560; line-height: 1; }
        .countdown-box .label { font-size: 11px; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1px; margin-top: 5px; }
        .slider-dots { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); z-index: 10; display: flex; gap: 10px; }
        .dot { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,0.3); cursor: pointer; transition: all 0.3s; border: none; }
        .dot.active { background: #e94560; transform: scale(1.3); }
        .slider-prev, .slider-next { position: absolute; top: 50%; z-index: 10; transform: translateY(-50%); background: rgba(255,255,255,0.1); border: 2px solid rgba(255,255,255,0.2); color: #fff; width: 55px; height: 55px; border-radius: 50%; font-size: 20px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
        .slider-prev { left: 30px; }
        .slider-next { right: 30px; }
        .slider-prev:hover, .slider-next:hover { background: #e94560; border-color: #e94560; }

        /* ABOUT */
        .about-section { padding: 100px 0; background: #111; }
        .about-section h2 { font-size: 42px; font-weight: 800; margin-bottom: 20px; }
        .about-section p { color: rgba(255,255,255,0.5); font-size: 16px; line-height: 1.9; margin-bottom: 30px; }
        .btn-read { border: 2px solid #e94560; color: #e94560; padding: 12px 30px; border-radius: 4px; font-weight: 600; text-decoration: none; transition: all 0.3s; margin-right: 15px; display: inline-block; }
        .btn-read:hover { background: #e94560; color: #fff; }
        .btn-register { background: #e94560; color: #fff; padding: 12px 30px; border-radius: 4px; font-weight: 600; text-decoration: none; transition: all 0.3s; display: inline-block; }
        .btn-register:hover { background: #c73652; color: #fff; }
        .event-grid-item { position: relative; overflow: hidden; border-radius: 4px; cursor: pointer; }
        .event-grid-item img { width: 100%; height: 220px; object-fit: cover; transition: transform 0.5s; }
        .event-grid-item:hover img { transform: scale(1.08); }
        .event-grid-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.85)); padding: 20px 15px 15px; transform: translateY(100%); transition: transform 0.3s; }
        .event-grid-item:hover .event-grid-overlay { transform: translateY(0); }
        .event-grid-overlay h6 { font-weight: 700; margin: 0; font-size: 15px; }
        .event-grid-overlay span { font-size: 12px; color: #e94560; }

        /* NEXT EVENTS */
        .next-events { padding: 100px 0; background: #0d0d0d; }
        .next-events h2 { font-size: 42px; font-weight: 800; margin-bottom: 15px; }
        .next-events p { color: rgba(255,255,255,0.45); font-size: 15px; line-height: 1.8; margin-bottom: 50px; }
        .event-list-card { display: flex; gap: 20px; align-items: flex-start; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: 8px; padding: 20px; margin-bottom: 20px; transition: all 0.3s; }
        .event-list-card:hover { border-color: rgba(233,69,96,0.3); background: rgba(233,69,96,0.04); transform: translateX(5px); }
        .event-list-card img { width: 90px; height: 90px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
        .event-score { font-size: 28px; font-weight: 900; color: #e94560; flex-shrink: 0; width: 50px; text-align: center; }
        .event-list-info h5 { font-weight: 700; font-size: 17px; margin-bottom: 5px; }
        .event-list-info .date { font-size: 13px; color: rgba(255,255,255,0.4); margin-bottom: 8px; }
        .event-list-info p { font-size: 13px; color: rgba(255,255,255,0.45); margin: 0; }
        .btn-buy { background: #e94560; color: #fff; padding: 8px 22px; border-radius: 4px; font-size: 13px; font-weight: 600; text-decoration: none; margin-top: 12px; display: inline-block; transition: all 0.3s; }
        .btn-buy:hover { background: #c73652; color: #fff; }

        /* CITY EVENTS */
        .city-events { padding: 100px 0; background: #111; }
        .city-tabs { margin-bottom: 40px; border-bottom: 2px solid rgba(255,255,255,0.08); }
        .city-tab { background: none; border: none; color: rgba(255,255,255,0.4); font-size: 15px; font-weight: 600; padding: 12px 25px; cursor: pointer; transition: all 0.3s; text-transform: uppercase; letter-spacing: 0.5px; }
        .city-tab.active { color: #e94560; border-bottom: 2px solid #e94560; margin-bottom: -2px; }
        .city-slider-item { position: relative; overflow: hidden; border-radius: 8px; }
        .city-slider-item img { width: 100%; height: 280px; object-fit: cover; transition: transform 0.4s; }
        .city-slider-item:hover img { transform: scale(1.05); }
        .city-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.9)); padding: 30px 20px 20px; }
        .city-overlay h4 { font-weight: 800; font-size: 20px; margin-bottom: 5px; }
        .city-overlay span { font-size: 13px; color: rgba(255,255,255,0.5); }
        .city-plus { position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; background: #e94560; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px; text-decoration: none; transition: transform 0.3s; }
        .city-plus:hover { transform: rotate(90deg); color: #fff; }

        /* PARTNERS */
        .partners { padding: 70px 0; background: #0d0d0d; border-top: 1px solid rgba(255,255,255,0.05); }
        .partner-logo { opacity: 0.4; filter: grayscale(100%); transition: all 0.3s; text-align: center; }
        .partner-logo:hover { opacity: 1; filter: none; }
        .partner-logo span { font-size: 22px; font-weight: 800; color: #fff; letter-spacing: 2px; }

        /* FOOTER */
        footer { background: #0a0a0a; border-top: 1px solid rgba(255,255,255,0.05); padding: 40px 0 25px; }
        .footer-nav a { color: rgba(255,255,255,0.5); text-decoration: none; margin: 0 12px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; transition: color 0.3s; }
        .footer-nav a:hover { color: #e94560; }
        .social-links a { width: 38px; height: 38px; border: 1px solid rgba(255,255,255,0.15); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.5); text-decoration: none; margin: 0 5px; transition: all 0.3s; font-size: 15px; }
        .social-links a:hover { background: #e94560; border-color: #e94560; color: #fff; }

        @media (max-width: 768px) {
            .slide-content h1 { font-size: 38px; }
            .countdown { gap: 10px; }
            .countdown-box { padding: 10px 15px; min-width: 65px; }
            .countdown-box .num { font-size: 26px; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="#" style="line-height:1;">
            <span>Event<b>Hub</b></span>
            <div style="font-size:10px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.55);margin-top:2px;">
                One Hub. Every Event.
            </div>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a href="#" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="#about" class="nav-link">About Us</a></li>
                <li class="nav-item"><a href="#events" class="nav-link">Events</a></li>
                <li class="nav-item"><a href="#next" class="nav-link">Upcoming</a></li>
                <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-ticket">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" style="color:rgba(255,255,255,0.7);text-decoration:none;font-weight:500;font-size:14px;">Login</a>
                    <a href="{{ route('register') }}" class="btn-ticket">Buy Tickets</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- HERO SLIDER --}}
<section class="hero-slider">
    <div class="slide active" id="slide1" style="background-image:url('https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=1920&h=1080&fit=crop')">
        <div class="slide-content">
            <div class="slide-number">1</div>
            <h1>We have the <br><span style="color:#e94560;">Best Events.</span><br>Get your ticket now!</h1>
            <div class="countdown" id="countdown1"></div>
        </div>
    </div>
    <div class="slide" id="slide2" style="background-image:url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1920&h=1080&fit=crop')">
        <div class="slide-content">
            <div class="slide-number">2</div>
            <h1>Tech Conferences <br><span style="color:#e94560;">& Workshops.</span><br>Register Today!</h1>
            <div class="countdown" id="countdown2"></div>
        </div>
    </div>
    <div class="slide" id="slide3" style="background-image:url('https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=1920&h=1080&fit=crop')">
        <div class="slide-content">
            <div class="slide-number">3</div>
            <h1>Music Nights <br><span style="color:#e94560;">& Festivals.</span><br>Book Your Seat!</h1>
            <div class="countdown" id="countdown3"></div>
        </div>
    </div>
    <button class="slider-prev" onclick="changeSlide(-1)"><i class="bi bi-chevron-left"></i></button>
    <button class="slider-next" onclick="changeSlide(1)"><i class="bi bi-chevron-right"></i></button>
    <div class="slider-dots">
        <button class="dot active" onclick="goToSlide(0)"></button>
        <button class="dot" onclick="goToSlide(1)"></button>
        <button class="dot" onclick="goToSlide(2)"></button>
    </div>
</section>

{{-- ABOUT --}}
<section class="about-section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div style="font-size:42px;font-weight:900;margin-bottom:20px;">Event<b style="color:#e94560;">Hub</b></div>
                <h2>What is EventHub and why choose our services?</h2>
                <p>EventHub is Pakistan's premier event management platform. We connect organizers with attendees, making it seamless to discover, book, and manage events — from tech conferences to qawwali nights.</p>
                <p>With AI-powered features, QR code ticketing, Stripe payments, and real-time analytics, EventHub is the complete solution for modern event management.</p>
                <div>
                    <a href="#events" class="btn-read">Read More</a>
                    <a href="{{ route('register') }}" class="btn-register">Register Now</a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="event-grid-item">
                            <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=400&h=300&fit=crop" alt="">
                            <div class="event-grid-overlay"><h6>Music Concert</h6><span>August 25</span></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="event-grid-item">
                            <img src="https://images.unsplash.com/photo-1561489413-985b06da5bee?w=400&h=300&fit=crop" alt="">
                            <div class="event-grid-overlay"><h6>Street Art Fest</h6><span>November 28</span></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="event-grid-item">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&h=300&fit=crop" alt="">
                            <div class="event-grid-overlay"><h6>Tech Summit</h6><span>August 28</span></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="event-grid-item">
                            <img src="https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=400&h=300&fit=crop" alt="">
                            <div class="event-grid-overlay"><h6>Qawwali Night</h6><span>August 28</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- NEXT EVENTS --}}
<section class="next-events" id="next">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <h2>Our next events</h2>
                <p>Discover the most anticipated events coming up on EventHub. Book your tickets before they sell out!</p>
                <div class="row g-3">
                    <div class="col-6">
                        <div style="background:rgba(233,69,96,0.1);border:1px solid rgba(233,69,96,0.2);border-radius:8px;padding:20px;text-align:center;">
                            <div style="font-size:36px;font-weight:900;color:#e94560;">500+</div>
                            <div style="font-size:13px;color:rgba(255,255,255,0.4);">Events</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:rgba(249,115,22,0.1);border:1px solid rgba(249,115,22,0.2);border-radius:8px;padding:20px;text-align:center;">
                            <div style="font-size:36px;font-weight:900;color:#f97316;">10K+</div>
                            <div style="font-size:13px;color:rgba(255,255,255,0.4);">Attendees</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" id="events">
                @forelse($upcomingEvents as $event)
                <div class="event-list-card">
                    @if($event->banner_image)
                        <img src="{{ asset('storage/' . $event->banner_image) }}" alt="">
                    @else
                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=200&h=200&fit=crop" alt="">
                    @endif
                    <div class="event-score">{{ rand(7,9) }}.{{ rand(1,9) }}</div>
                    <div class="event-list-info">
                        <h5>{{ $event->title }}</h5>
                        <div class="date">
                            <i class="bi bi-calendar me-1"></i>
                            {{ \Carbon\Carbon::parse($event->event_date)->format('l M d, Y') }} — {{ $event->venue }}
                        </div>
                        <p>{{ Str::limit($event->description, 80) }}</p>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            <span style="font-size:16px;font-weight:800;color:#e94560;">
                                @if($event->ticket_price == 0) FREE
                                @else Rs. {{ number_format($event->ticket_price, 0) }}
                                @endif
                            </span>
                            <a href="{{ route('register') }}" class="btn-buy">Buy Tickets</a>
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align:center;color:rgba(255,255,255,0.3);padding:40px;">
                    <i class="bi bi-calendar-x" style="font-size:40px;"></i>
                    <p class="mt-3">No upcoming events right now</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- CITY EVENTS --}}
<section class="city-events">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold mb-3" style="font-size:42px;">Events in Pakistan</h2>
                <div class="city-tabs d-flex">
                    <button class="city-tab active" onclick="setCity(this, 'karachi')">Karachi</button>
                    <button class="city-tab" onclick="setCity(this, 'lahore')">Lahore</button>
                    <button class="city-tab" onclick="setCity(this, 'islamabad')">Islamabad</button>
                </div>
            </div>
        </div>

        {{-- Karachi --}}
        <div id="city-karachi" class="city-content">
            @if($karachiEvents->count() > 0)
            <div class="row g-3">
                @foreach($karachiEvents as $event)
                <div class="col-md-4">
                    <div class="city-slider-item">
                        @if($event->banner_image)
                            <img src="{{ asset('storage/' . $event->banner_image) }}" alt="">
                        @else
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&h=400&fit=crop" alt="">
                        @endif
                        <div class="city-overlay">
                            <h4>{{ $event->title }}</h4>
                            <span>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('l M d, Y') }} —
                                @if($event->ticket_price == 0) FREE
                                @else Rs. {{ number_format($event->ticket_price, 0) }}
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('register') }}" class="city-plus">+</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5" style="color:rgba(255,255,255,0.3);">
                <i class="bi bi-calendar-x" style="font-size:40px;"></i>
                <p class="mt-3">No events in Karachi right now</p>
            </div>
            @endif
        </div>

        {{-- Lahore --}}
        <div id="city-lahore" class="city-content" style="display:none;">
            @if($lahoreEvents->count() > 0)
            <div class="row g-3">
                @foreach($lahoreEvents as $event)
                <div class="col-md-4">
                    <div class="city-slider-item">
                        @if($event->banner_image)
                            <img src="{{ asset('storage/' . $event->banner_image) }}" alt="">
                        @else
                            <img src="https://images.unsplash.com/photo-1561489413-985b06da5bee?w=600&h=400&fit=crop" alt="">
                        @endif
                        <div class="city-overlay">
                            <h4>{{ $event->title }}</h4>
                            <span>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('l M d, Y') }} —
                                @if($event->ticket_price == 0) FREE
                                @else Rs. {{ number_format($event->ticket_price, 0) }}
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('register') }}" class="city-plus">+</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5" style="color:rgba(255,255,255,0.3);">
                <i class="bi bi-calendar-x" style="font-size:40px;"></i>
                <p class="mt-3">No events in Lahore right now</p>
            </div>
            @endif
        </div>

        {{-- Islamabad --}}
        <div id="city-islamabad" class="city-content" style="display:none;">
            @if($islamabadEvents->count() > 0)
            <div class="row g-3">
                @foreach($islamabadEvents as $event)
                <div class="col-md-4">
                    <div class="city-slider-item">
                        @if($event->banner_image)
                            <img src="{{ asset('storage/' . $event->banner_image) }}" alt="">
                        @else
                            <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=600&h=400&fit=crop" alt="">
                        @endif
                        <div class="city-overlay">
                            <h4>{{ $event->title }}</h4>
                            <span>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('l M d, Y') }} —
                                @if($event->ticket_price == 0) FREE
                                @else Rs. {{ number_format($event->ticket_price, 0) }}
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('register') }}" class="city-plus">+</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5" style="color:rgba(255,255,255,0.3);">
                <i class="bi bi-calendar-x" style="font-size:40px;"></i>
                <p class="mt-3">No events in Islamabad right now</p>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- PARTNERS --}}
<section class="partners">
    <div class="container">
        <div class="text-center mb-5">
            <h5 style="color:rgba(255,255,255,0.3);font-size:12px;text-transform:uppercase;letter-spacing:3px;">Our Partners</h5>
        </div>
        <div class="row align-items-center justify-content-center g-4">
            @foreach(['PIXAR', 'GOOGLE', 'NETFLIX', 'AMAZON', 'APPLE', 'MICROSOFT'] as $partner)
            <div class="col-6 col-md-2 partner-logo"><span>{{ $partner }}</span></div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section style="padding:100px 0;background:#0d0d0d;text-align:center;" id="contact">
    <div class="container">
        <div style="max-width:600px;margin:0 auto;">
            <div style="display:inline-block;background:rgba(233,69,96,0.1);border:1px solid rgba(233,69,96,0.2);color:#e94560;padding:6px 20px;border-radius:50px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:2px;margin-bottom:25px;">
                🚀 Get Started
            </div>
            <h2 style="font-size:52px;font-weight:900;line-height:1.1;margin-bottom:20px;">
                Ready to Experience<br><span style="color:#e94560;">Amazing Events?</span>
            </h2>
            <p style="color:rgba(255,255,255,0.45);font-size:17px;line-height:1.8;margin-bottom:40px;">
                Join thousands of event-goers and organizers on EventHub today. It's completely free to get started!
            </p>
            <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;">
                <a href="{{ route('register') }}" style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;padding:18px 50px;border-radius:4px;font-size:15px;font-weight:700;text-decoration:none;text-transform:uppercase;letter-spacing:1.5px;">
                    Create Free Account
                </a>
                <a href="{{ route('login') }}" style="background:transparent;color:#fff;border:2px solid rgba(255,255,255,0.2);padding:16px 50px;border-radius:4px;font-size:15px;font-weight:600;text-decoration:none;text-transform:uppercase;letter-spacing:1px;">
                    Sign In
                </a>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div class="container">
        <div class="text-center mb-4">
            <span style="font-size:28px;font-weight:900;">Event<b style="color:#e94560;">Hub</b></span>
        </div>
        <div class="text-center footer-nav mb-4">
            <a href="#">Home</a>
            <a href="#about">About Us</a>
            <a href="#events">Events</a>
            <a href="#next">Upcoming</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="text-center social-links mb-4">
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-twitter"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-youtube"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
        </div>
        <hr style="border-color:rgba(255,255,255,0.05);">
        <p class="text-center" style="color:rgba(255,255,255,0.2);font-size:13px;margin:0;">
            Copyright © {{ date('Y') }} EventHub. All rights reserved. Made with ❤️ in Pakistan
        </p>
    </div>
</footer>

{{-- AI Chatbot Widget --}}
<div id="chatWidget" style="position:fixed;bottom:25px;right:25px;z-index:9999;">
    <button onclick="toggleChat()"
            style="width:60px;height:60px;border-radius:50%;border:none;
                   background:linear-gradient(135deg,#e94560,#f97316);
                   color:#fff;font-size:24px;cursor:pointer;
                   box-shadow:0 8px 25px rgba(233,69,96,0.4);transition:all 0.3s;"
            onmouseover="this.style.transform='scale(1.1)'"
            onmouseout="this.style.transform='scale(1)'">
        <i class="bi bi-stars"></i>
    </button>
    <div id="chatBox" class="d-none"
         style="width:340px;position:absolute;bottom:70px;right:0;
                border-radius:20px;overflow:hidden;
                box-shadow:0 20px 60px rgba(0,0,0,0.3);">
        <div style="background:linear-gradient(135deg,#1a1a2e,#e94560);padding:18px 20px;">
            <div style="color:#fff;font-weight:700;font-size:16px;"><i class="bi bi-stars me-2"></i>EventHub AI</div>
            <div style="color:rgba(255,255,255,0.6);font-size:12px;margin-top:3px;">Ask me about events, tickets & more!</div>
        </div>
        <div id="chatMessages" style="height:300px;overflow-y:auto;padding:15px;background:#0d0d0d;">
            <div class="d-flex mb-3">
                <div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);border-radius:12px;padding:10px 14px;font-size:13px;color:rgba(255,255,255,0.8);max-width:85%;">
                    👋 Hi! I'm EventHub AI. Ask me about upcoming events, ticket prices, venues, or anything else!
                </div>
            </div>
        </div>
        <div style="padding:12px;background:#111;border-top:1px solid rgba(255,255,255,0.05);display:flex;gap:8px;">
            <input type="text" id="chatInput"
                   style="flex:1;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:10px 14px;font-size:13px;color:#fff;outline:none;"
                   placeholder="Ask about events..."
                   onkeypress="if(event.key==='Enter') sendMessage()"
                   onfocus="this.style.borderColor='#e94560'"
                   onblur="this.style.borderColor='rgba(255,255,255,0.1)'">
            <button onclick="sendMessage()"
                    style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;border:none;border-radius:10px;padding:10px 16px;cursor:pointer;font-size:14px;">
                <i class="bi bi-send"></i>
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/ScrollTrigger.min.js"></script>
<script>
gsap.registerPlugin(ScrollTrigger);

// Navbar scroll
window.addEventListener('scroll', () => {
    document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 50);
});

// Slider
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');

function goToSlide(n) {
    slides[currentSlide].classList.remove('active');
    dots[currentSlide].classList.remove('active');
    currentSlide = (n + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
    gsap.from(slides[currentSlide].querySelector('.slide-content'), { y: 40, opacity: 0, duration: 0.8, ease: 'power3.out' });
}
function changeSlide(dir) { goToSlide(currentSlide + dir); }
setInterval(() => changeSlide(1), 5000);

// Countdown
function makeCountdown(containerId, targetDate) {
    const container = document.getElementById(containerId);
    if (!container) return;
    function update() {
        const diff = new Date(targetDate) - new Date();
        if (diff <= 0) return;
        const days = Math.floor(diff / 86400000);
        const hours = Math.floor((diff % 86400000) / 3600000);
        const minutes = Math.floor((diff % 3600000) / 60000);
        const seconds = Math.floor((diff % 60000) / 1000);
        container.innerHTML = `
            <div class="countdown-box"><div class="num">${days}</div><div class="label">Days</div></div>
            <div class="countdown-box"><div class="num">${hours}</div><div class="label">Hours</div></div>
            <div class="countdown-box"><div class="num">${minutes}</div><div class="label">Minutes</div></div>
            <div class="countdown-box"><div class="num">${seconds}</div><div class="label">Seconds</div></div>
        `;
    }
    update();
    setInterval(update, 1000);
}
makeCountdown('countdown1', '2026-08-25T20:00:00');
makeCountdown('countdown2', '2026-09-15T10:00:00');
makeCountdown('countdown3', '2026-10-01T18:00:00');

// City tabs
function setCity(el, city) {
    document.querySelectorAll('.city-content').forEach(c => c.style.display = 'none');
    document.querySelectorAll('.city-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('city-' + city).style.display = 'block';
    el.classList.add('active');
}

// GSAP Animations
gsap.utils.toArray('.event-list-card').forEach((el, i) => {
    gsap.from(el, { scrollTrigger: { trigger: el, start: 'top 85%' }, opacity: 0, x: -40, duration: 0.7, delay: i * 0.15, ease: 'power3.out' });
});
gsap.utils.toArray('.city-slider-item').forEach((el, i) => {
    gsap.from(el, { scrollTrigger: { trigger: el, start: 'top 85%' }, opacity: 0, y: 40, duration: 0.7, delay: i * 0.15, ease: 'power3.out' });
});
gsap.utils.toArray('.event-grid-item').forEach((el, i) => {
    gsap.from(el, { scrollTrigger: { trigger: el, start: 'top 85%' }, opacity: 0, scale: 0.95, duration: 0.6, delay: i * 0.1, ease: 'power3.out' });
});
gsap.from('.slide.active .slide-content', { y: 60, opacity: 0, duration: 1.2, ease: 'power3.out', delay: 0.3 });

// AI Chatbot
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

    fetch('/ai/chatbot', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ message })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('loadingMsg')?.remove();
        appendMessage(data.reply || 'Sorry, try again!', 'bot');
    })
    .catch(() => {
        document.getElementById('loadingMsg')?.remove();
        appendMessage('Please login to chat with AI!', 'bot');
    });
}

function appendMessage(text, sender, id = '') {
    const messages = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = 'd-flex mb-2 ' + (sender === 'user' ? 'justify-content-end' : '');
    if (id) div.id = id;
    div.innerHTML = sender === 'user'
        ? `<div style="background:linear-gradient(135deg,#e94560,#f97316);color:#fff;border-radius:12px;padding:9px 14px;font-size:13px;max-width:85%;">${text}</div>`
        : `<div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);color:rgba(255,255,255,0.8);border-radius:12px;padding:9px 14px;font-size:13px;max-width:85%;">${text}</div>`;
    messages.appendChild(div);
    messages.scrollTop = messages.scrollHeight;
}
</script>
</body>
</html>