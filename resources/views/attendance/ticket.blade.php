@extends('layouts.app')
@section('title', 'My Ticket')

@section('content')

<div class="mb-4">
    <a href="{{ route('booking.index') }}"
       style="color:#666;text-decoration:none;font-size:14px;font-weight:600;">
        <i class="bi bi-arrow-left me-2"></i>Back to Bookings
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">

        <div id="ticketCard" style="border-radius:24px;overflow:hidden;
                                     box-shadow:0 25px 60px rgba(0,0,0,0.15);">

            {{-- Ticket Header --}}
            <div style="background:linear-gradient(135deg,#1a1a2e 0%,#e94560 100%);
                        padding:35px;text-align:center;position:relative;overflow:hidden;">
                <div style="position:absolute;top:-30px;right:-30px;width:150px;height:150px;
                            background:rgba(255,255,255,0.05);border-radius:50%;"></div>
                <div style="position:absolute;bottom:-40px;left:-40px;width:180px;height:180px;
                            background:rgba(255,255,255,0.03);border-radius:50%;"></div>
                <div style="position:relative;z-index:2;">
                    <div style="font-size:13px;color:rgba(255,255,255,0.6);
                                text-transform:uppercase;letter-spacing:2px;margin-bottom:10px;">
                        🎫 EventHub Ticket
                    </div>
                    <h4 style="color:#fff;font-weight:900;font-size:24px;margin:0;line-height:1.3;">
                        {{ $booking->event->title }}
                    </h4>
                    <div style="margin-top:15px;">
                        @if($booking->status == 'confirmed')
                            <span style="background:rgba(34,197,94,0.2);border:1px solid rgba(34,197,94,0.4);
                                         color:#4ade80;padding:6px 20px;border-radius:20px;
                                         font-size:13px;font-weight:700;">✓ Confirmed</span>
                        @elseif($booking->status == 'attended')
                            <span style="background:rgba(99,102,241,0.2);border:1px solid rgba(99,102,241,0.4);
                                         color:#a5b4fc;padding:6px 20px;border-radius:20px;
                                         font-size:13px;font-weight:700;">✓ Attended</span>
                        @else
                            <span style="background:rgba(239,68,68,0.2);border:1px solid rgba(239,68,68,0.4);
                                         color:#fca5a5;padding:6px 20px;border-radius:20px;
                                         font-size:13px;font-weight:700;">✗ Cancelled</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Dashed Separator --}}
            <div style="background:#f8f9fa;position:relative;">
                <div style="position:absolute;top:-15px;left:-15px;width:30px;height:30px;
                            background:#fff;border-radius:50%;box-shadow:inset -3px 0 5px rgba(0,0,0,0.05);"></div>
                <div style="position:absolute;top:-15px;right:-15px;width:30px;height:30px;
                            background:#fff;border-radius:50%;box-shadow:inset 3px 0 5px rgba(0,0,0,0.05);"></div>
                <div style="border-top:2px dashed #dee2e6;margin:0 20px;"></div>
            </div>

            {{-- Ticket Body --}}
            <div style="background:#f8f9fa;padding:30px;">

                {{-- QR Code --}}
                <div style="text-align:center;margin-bottom:25px;">
                    <div style="background:#fff;border-radius:16px;padding:20px;
                                display:inline-block;box-shadow:0 5px 20px rgba(0,0,0,0.08);">
                        <div id="qrcode"></div>
                    </div>
                    <div style="margin-top:12px;font-size:16px;font-weight:800;
                                color:#e94560;letter-spacing:3px;">
                        {{ $booking->booking_reference }}
                    </div>
                    <div style="font-size:12px;color:#999;margin-top:5px;">
                        Show this QR code at the event entrance
                    </div>
                </div>

                {{-- Ticket Details Grid --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                    <div style="background:#fff;border-radius:12px;padding:16px;">
                        <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;margin-bottom:5px;">Attendee</div>
                        <div style="font-weight:700;font-size:14px;color:#333;">{{ $booking->user->name }}</div>
                    </div>
                    <div style="background:#fff;border-radius:12px;padding:16px;">
                        <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;margin-bottom:5px;">Tickets</div>
                        <div style="font-weight:700;font-size:14px;color:#333;">{{ $booking->tickets_count }} Ticket(s)</div>
                    </div>
                    <div style="background:#fff;border-radius:12px;padding:16px;">
                        <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;margin-bottom:5px;">Date</div>
                        <div style="font-weight:700;font-size:14px;color:#333;">
                            {{ \Carbon\Carbon::parse($booking->event->event_date)->format('d M Y') }}
                        </div>
                    </div>
                    <div style="background:#fff;border-radius:12px;padding:16px;">
                        <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;margin-bottom:5px;">Time</div>
                        <div style="font-weight:700;font-size:14px;color:#333;">
                            {{ \Carbon\Carbon::parse($booking->event->event_time)->format('h:i A') }}
                        </div>
                    </div>
                    <div style="background:#fff;border-radius:12px;padding:16px;">
                        <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;margin-bottom:5px;">Venue</div>
                        <div style="font-weight:700;font-size:14px;color:#333;">{{ $booking->event->venue }}</div>
                    </div>
                    <div style="background:#fff;border-radius:12px;padding:16px;">
                        <div style="font-size:11px;color:#999;text-transform:uppercase;letter-spacing:1px;margin-bottom:5px;">Amount</div>
                        <div style="font-weight:700;font-size:14px;color:{{ $booking->total_amount == 0 ? '#22c55e' : '#e94560' }}">
                            @if($booking->total_amount == 0) FREE
                            @else Rs. {{ number_format($booking->total_amount, 0) }}
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- Ticket Footer --}}
            <div style="background:#1a1a2e;padding:18px;text-align:center;">
                <div style="font-size:12px;color:rgba(255,255,255,0.3);">
                    © {{ date('Y') }} EventHub — Powered by EventHub Platform
                </div>
            </div>

        </div>

        {{-- Action Buttons --}}
        <div class="d-flex gap-3 mt-4 justify-content-center">
            <button onclick="window.print()"
                    style="background:#fff;color:#333;border:2px solid #eee;
                           padding:12px 25px;border-radius:12px;font-size:14px;
                           font-weight:600;cursor:pointer;transition:all 0.3s;"
                    onmouseover="this.style.borderColor='#333'"
                    onmouseout="this.style.borderColor='#eee'">
                <i class="bi bi-printer me-2"></i>Print
            </button>
            <button onclick="downloadPDF()"
                    style="background:linear-gradient(135deg,#e94560,#f97316);
                           color:#fff;border:none;padding:12px 30px;border-radius:12px;
                           font-size:14px;font-weight:700;cursor:pointer;
                           box-shadow:0 5px 20px rgba(233,69,96,0.3);transition:all 0.3s;"
                    onmouseover="this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.transform=''">
                <i class="bi bi-download me-2"></i>Download PDF
            </button>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
     var ticketUrl = "{{ url('/verify/' . $booking->booking_reference) }}";
    console.log(ticketUrl); // Check karo console mein kya aa raha hai
    new QRCode(document.getElementById("qrcode"), {
    text: "{{ url('/verify/' . $booking->booking_reference) }}",
    width: 160, height: 160,
    colorDark: "#1a1a2e",
    colorLight: "#ffffff",
});

    function downloadPDF() {
    // Pehle QR image ko canvas mein convert karo
    const qrImg = document.querySelector('#qrcode img');
    const qrCanvas = document.querySelector('#qrcode canvas');

    if (qrCanvas) {
        // Canvas se image banana
        const dataUrl = qrCanvas.toDataURL('image/png');
        const img = document.createElement('img');
        img.src = dataUrl;
        img.style.width = '160px';
        img.style.height = '160px';
        const qrDiv = document.getElementById('qrcode');
        qrDiv.innerHTML = '';
        qrDiv.appendChild(img);
    }

    setTimeout(() => {
        const element = document.getElementById('ticketCard');
        const opt = {
            margin: 10,
            filename: '{{ $booking->booking_reference }}.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: {
                scale: 3,
                useCORS: true,
                allowTaint: true,
                logging: false,
                onclone: function(doc) {
                    const qr = doc.getElementById('qrcode');
                    if(qr) qr.style.display = 'block';
                }
            },
            jsPDF: { unit: 'mm', format: 'a5', orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save();
    }, 1000);
}
</script>
@endpush

@endsection