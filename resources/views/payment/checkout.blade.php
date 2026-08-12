@extends('layouts.app')
@section('title', 'Checkout')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('events.browse') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;transition:all 0.3s;"
       onmouseover="this.style.borderColor='#e94560';this.style.color='#e94560'"
       onmouseout="this.style.borderColor='#eee';this.style.color='#333'">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Checkout</h4>
        <p class="text-muted mb-0 small">Complete your ticket booking</p>
    </div>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <div class="row g-4">

            {{-- Left: Event Summary --}}
            <div class="col-md-5">

                {{-- Event Card --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;overflow:hidden;">
                    @if($event->banner_image)
                        <img src="{{ asset('storage/' . $event->banner_image) }}"
                             style="width:100%;height:160px;object-fit:cover;">
                    @else
                        <div style="width:100%;height:160px;
                                    background:linear-gradient(135deg,#1a1a2e,#e94560);
                                    display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-calendar-event" style="font-size:40px;color:rgba(255,255,255,0.3);"></i>
                        </div>
                    @endif
                    <div class="p-4">
                        <span style="background:rgba(13,202,240,0.1);color:#0dcaf0;
                                     padding:3px 12px;border-radius:20px;font-size:11px;
                                     font-weight:700;text-transform:uppercase;">
                            {{ $event->category }}
                        </span>
                        <h6 class="fw-bold mt-2 mb-3" style="font-size:16px;">{{ $event->title }}</h6>
                        <div class="d-flex flex-column gap-2">
                            <div style="font-size:13px;color:#666;">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>{{ $event->venue }}
                            </div>
                            <div style="font-size:13px;color:#666;">
                                <i class="bi bi-calendar-fill text-primary me-2"></i>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                            </div>
                            <div style="font-size:13px;color:#666;">
                                <i class="bi bi-clock-fill text-warning me-2"></i>
                                {{ \Carbon\Carbon::parse($event->event_time)->format('h:i A') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Secure Badge --}}
                <div style="background:rgba(25,135,84,0.05);border:1px solid rgba(25,135,84,0.15);
                            border-radius:12px;padding:15px;text-align:center;">
                    <i class="bi bi-shield-check text-success" style="font-size:24px;"></i>
                    <div style="font-size:13px;font-weight:700;color:#198754;margin-top:5px;">
                        Secured by Stripe
                    </div>
                    <div style="font-size:11px;color:#999;margin-top:3px;">
                        256-bit SSL encryption
                    </div>
                </div>

            </div>

            {{-- Right: Order Form --}}
            <div class="col-md-7">
                <div class="card border-0 shadow-sm" style="border-radius:20px;">
                    <div class="card-body p-4">

                        <h6 class="fw-bold mb-4" style="font-size:16px;">🎟️ Order Summary</h6>

                        <form action="{{ route('payment.session', $event) }}" method="POST">
                            @csrf

                            {{-- Tickets --}}
                            <div class="mb-4">
                                <label style="font-size:13px;font-weight:700;color:#555;
                                              text-transform:uppercase;letter-spacing:0.5px;
                                              display:block;margin-bottom:10px;">
                                    Number of Tickets
                                </label>
                                <input type="number" name="tickets_count" id="ticketCount"
                                       style="width:100%;border:2px solid #eee;border-radius:12px;
                                              padding:13px 16px;font-size:15px;outline:none;
                                              transition:all 0.3s;"
                                       value="1" min="1" max="10"
                                       onchange="updateTotal()"
                                       onfocus="this.style.borderColor='#e94560'"
                                       onblur="this.style.borderColor='#eee'">
                            </div>

                            {{-- Price Breakdown --}}
                            <div style="background:#f8f9fa;border-radius:12px;padding:16px;margin-bottom:20px;">
                                <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                                    <span style="color:#666;">Price per ticket</span>
                                    <span class="fw-semibold">
                                        @if($event->ticket_price == 0)
                                            <span style="color:#22c55e;">FREE</span>
                                        @else
                                            Rs. {{ number_format($event->ticket_price, 0) }}
                                        @endif
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                                    <span style="color:#666;">Tickets</span>
                                    <span class="fw-semibold" id="ticketDisplay">1</span>
                                </div>
                                <hr style="border-color:#eee;">
                                <div class="d-flex justify-content-between">
                                    <span style="font-weight:700;font-size:15px;">Total</span>
                                    <span style="font-weight:900;font-size:20px;
                                                 background:linear-gradient(135deg,#e94560,#f97316);
                                                 -webkit-background-clip:text;
                                                 -webkit-text-fill-color:transparent;"
                                          id="totalAmount">
                                        @if($event->ticket_price == 0)
                                            FREE
                                        @else
                                            Rs. {{ number_format($event->ticket_price, 0) }}
                                        @endif
                                    </span>
                                </div>
                            </div>

                            {{-- Submit --}}
                            @if($event->ticket_price == 0)
                                <button type="submit"
                                        style="width:100%;background:linear-gradient(135deg,#198754,#20c997);
                                               color:#fff;border:none;padding:16px;border-radius:12px;
                                               font-size:15px;font-weight:700;cursor:pointer;
                                               transition:all 0.3s;box-shadow:0 5px 20px rgba(25,135,84,0.3);"
                                        onmouseover="this.style.transform='translateY(-2px)'"
                                        onmouseout="this.style.transform=''">
                                    <i class="bi bi-ticket me-2"></i>Book Free Ticket
                                </button>
                            @else
                                <button type="submit"
                                        style="width:100%;background:linear-gradient(135deg,#e94560,#f97316);
                                               color:#fff;border:none;padding:16px;border-radius:12px;
                                               font-size:15px;font-weight:700;cursor:pointer;
                                               transition:all 0.3s;box-shadow:0 5px 20px rgba(233,69,96,0.3);"
                                        onmouseover="this.style.transform='translateY(-2px)'"
                                        onmouseout="this.style.transform=''">
                                    <i class="bi bi-credit-card me-2"></i>Pay with Stripe
                                </button>
                                <div class="text-center mt-3" style="font-size:12px;color:#999;">
                                    <i class="bi bi-lock-fill me-1"></i>
                                    Test card: 4242 4242 4242 4242 | Exp: 12/34 | CVV: 123
                                </div>
                            @endif

                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    const price = {{ $event->ticket_price }};
    function updateTotal() {
        const tickets = document.getElementById('ticketCount').value;
        document.getElementById('ticketDisplay').innerText = tickets;
        const total = price * tickets;
        document.getElementById('totalAmount').innerText =
            price == 0 ? 'FREE' : 'Rs. ' + total.toLocaleString();
    }
</script>
@endpush

@endsection