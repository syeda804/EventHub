@extends('layouts.app')
@section('title', 'QR Scanner')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('dashboard') }}"
       style="width:40px;height:40px;background:#f8f9fa;border:2px solid #eee;
              border-radius:12px;display:flex;align-items:center;justify-content:center;
              text-decoration:none;color:#333;transition:all 0.3s;"
       onmouseover="this.style.borderColor='#e94560';this.style.color='#e94560'"
       onmouseout="this.style.borderColor='#eee';this.style.color='#333'">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">QR Scanner</h4>
        <p class="text-muted mb-0 small">Scan attendee QR codes to mark attendance</p>
    </div>
</div>

<div class="row g-4 justify-content-center">

    {{-- Scanner --}}
    <div class="col-lg-5">

        {{-- Camera Scanner --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1a1a2e,#16213e);padding:20px 25px;">
                <h6 style="color:#fff;font-weight:700;margin:0;">
                    <i class="bi bi-camera me-2" style="color:#e94560;"></i>
                    Camera Scanner
                </h6>
            </div>
            <div class="card-body p-4">
                <div id="reader"
                     style="border-radius:12px;overflow:hidden;background:#f8f9fa;
                            min-height:250px;display:flex;align-items:center;
                            justify-content:center;" >
                    <div id="cameraPlaceholder" class="text-center p-4">
                        <i class="bi bi-camera" style="font-size:50px;color:#ddd;"></i>
                        <div style="font-size:14px;color:#999;margin-top:10px;">
                            Click "Start Camera" to begin scanning
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-3">
                    <button id="startBtn" onclick="startScanner()"
                            style="flex:1;background:linear-gradient(135deg,#e94560,#f97316);
                                   color:#fff;border:none;padding:13px;border-radius:12px;
                                   font-size:14px;font-weight:700;cursor:pointer;
                                   transition:all 0.3s;box-shadow:0 5px 15px rgba(233,69,96,0.3);"
                            onmouseover="this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.transform=''">
                        <i class="bi bi-camera me-2"></i>Start Camera
                    </button>
                    <button id="stopBtn" onclick="stopScanner()"
                            style="flex:1;background:#f8f9fa;color:#333;border:2px solid #eee;
                                   padding:13px;border-radius:12px;font-size:14px;
                                   font-weight:700;cursor:pointer;display:none;transition:all 0.3s;"
                            onmouseover="this.style.borderColor='#333'"
                            onmouseout="this.style.borderColor='#eee'">
                        <i class="bi bi-stop-circle me-2"></i>Stop
                    </button>
                </div>
            </div>
        </div>

        {{-- Manual Entry --}}
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="font-size:15px;">
                    ⌨️ Manual Entry
                </h6>
                <p class="text-muted mb-3" style="font-size:13px;">
                    Enter the booking reference manually if camera is not available
                </p>
                <div class="d-flex gap-2">
                    <input type="text" id="manualRef"
                           style="flex:1;border:2px solid #eee;border-radius:12px;
                                  padding:13px 16px;font-size:14px;outline:none;
                                  transition:all 0.3s;"
                           placeholder="e.g. EH-XXXXXXXX"
                           onfocus="this.style.borderColor='#e94560'"
                           onblur="this.style.borderColor='#eee'"
                           onkeypress="if(event.key==='Enter') verifyManual()">
                    <button onclick="verifyManual()"
                            style="background:linear-gradient(135deg,#e94560,#f97316);
                                   color:#fff;border:none;padding:13px 20px;
                                   border-radius:12px;font-size:14px;font-weight:700;
                                   cursor:pointer;transition:all 0.3s;
                                   box-shadow:0 5px 15px rgba(233,69,96,0.25);"
                            onmouseover="this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.transform=''">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>

    </div>

    {{-- Result & Stats --}}
    <div class="col-lg-5">

        {{-- Result Box --}}
        <div id="resultBox" class="mb-4" style="display:none;">
            <div class="card border-0 shadow-sm" style="border-radius:20px;overflow:hidden;"
                 id="resultCard">
                <div id="resultHeader" style="padding:20px 25px;">
                    <h6 id="resultTitle" style="color:#fff;font-weight:700;margin:0;font-size:18px;"></h6>
                </div>
                <div class="card-body p-4" id="resultContent"></div>
            </div>
        </div>

        {{-- Instructions --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:20px;" id="instructionsBox">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="font-size:15px;">📋 How to Use</h6>
                <div class="d-flex flex-column gap-3">
                    @foreach([
                        ['1', '#e94560', 'Start Camera', 'Click "Start Camera" button to activate your device camera'],
                        ['2', '#f97316', 'Point at QR', 'Point the camera at the attendee\'s QR code ticket'],
                        ['3', '#22c55e', 'Auto Scan', 'QR code will be scanned automatically'],
                        ['4', '#0d6efd', 'Confirmed', 'Attendance is marked and result shown instantly'],
                    ] as $step)
                    <div class="d-flex align-items-start gap-3">
                        <div style="width:32px;height:32px;background:{{ $step[1] }};
                                    border-radius:50%;display:flex;align-items:center;
                                    justify-content:center;color:#fff;font-weight:800;
                                    font-size:13px;flex-shrink:0;">
                            {{ $step[0] }}
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:14px;">{{ $step[2] }}</div>
                            <div style="font-size:12px;color:#999;margin-top:2px;">{{ $step[3] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Scan Stats --}}
        <div class="card border-0 shadow-sm" style="border-radius:20px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="font-size:15px;">📊 Today's Stats</h6>
                <div class="row g-3">
                    <div class="col-6">
                        <div style="background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.2);
                                    border-radius:12px;padding:15px;text-align:center;">
                            <div style="font-size:28px;font-weight:900;color:#22c55e;"
                                 id="successCount">0</div>
                            <div style="font-size:12px;color:#666;">Successful</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="background:rgba(220,53,69,0.1);border:1px solid rgba(220,53,69,0.2);
                                    border-radius:12px;padding:15px;text-align:center;">
                            <div style="font-size:28px;font-weight:900;color:#dc3545;"
                                 id="failCount">0</div>
                            <div style="font-size:12px;color:#666;">Failed</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrCode = null;
    let successCount = 0;
    let failCount = 0;

    function startScanner() {
        document.getElementById('cameraPlaceholder').style.display = 'none';
        html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 250, height: 250 } },
            (decodedText) => {
                stopScanner();
                verifyQR(decodedText);
            }
        ).catch(err => {
            alert('Camera error: ' + err);
            document.getElementById('cameraPlaceholder').style.display = 'block';
        });

        document.getElementById('startBtn').style.display = 'none';
        document.getElementById('stopBtn').style.display = 'block';
    }

    function stopScanner() {
        if (html5QrCode) {
            html5QrCode.stop().then(() => {
                document.getElementById('startBtn').style.display = 'block';
                document.getElementById('stopBtn').style.display = 'none';
                document.getElementById('cameraPlaceholder').style.display = 'block';
            });
        }
    }

    function verifyManual() {
        const ref = document.getElementById('manualRef').value.trim();
        if (!ref) { alert('Please enter a booking reference!'); return; }
        verifyQR(ref);
    }

    function verifyQR(reference) {
        fetch('{{ route("attendance.verify") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ booking_reference: reference })
        })
        .then(res => res.json())
        .then(data => showResult(data))
        .catch(err => console.error(err));
    }

    function showResult(data) {
        const box     = document.getElementById('resultBox');
        const header  = document.getElementById('resultHeader');
        const title   = document.getElementById('resultTitle');
        const content = document.getElementById('resultContent');
        const instructions = document.getElementById('instructionsBox');

        box.style.display = 'block';
        instructions.style.display = 'none';

        if (data.success) {
            successCount++;
            document.getElementById('successCount').innerText = successCount;

            header.style.background = 'linear-gradient(135deg,#198754,#20c997)';
            title.innerHTML = '✅ Attendance Marked!';
            content.innerHTML = `
                <div class="text-center mb-4">
                    <div style="font-size:60px;">🎉</div>
                    <h5 style="font-weight:800;color:#198754;margin-top:10px;">
                        ${data.message}
                    </h5>
                </div>
                <div style="background:#f8f9fa;border-radius:12px;padding:16px;">
                    <div class="d-flex justify-content-between mb-2" style="font-size:14px;">
                        <span style="color:#666;">Attendee</span>
                        <span style="font-weight:700;">${data.data.name}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:14px;">
                        <span style="color:#666;">Event</span>
                        <span style="font-weight:700;">${data.data.event}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:14px;">
                        <span style="color:#666;">Reference</span>
                        <span style="font-weight:700;color:#e94560;">${data.data.reference}</span>
                    </div>
                    <div class="d-flex justify-content-between" style="font-size:14px;">
                        <span style="color:#666;">Tickets</span>
                        <span style="font-weight:700;">${data.data.tickets}</span>
                    </div>
                </div>
                <button onclick="resetScanner()"
                        style="width:100%;margin-top:15px;background:linear-gradient(135deg,#e94560,#f97316);
                               color:#fff;border:none;padding:13px;border-radius:12px;
                               font-size:14px;font-weight:700;cursor:pointer;">
                    <i class="bi bi-qr-code-scan me-2"></i>Scan Next
                </button>
            `;
        } else {
            failCount++;
            document.getElementById('failCount').innerText = failCount;

            header.style.background = 'linear-gradient(135deg,#dc3545,#e94560)';
            title.innerHTML = '❌ Scan Failed';
            content.innerHTML = `
                <div class="text-center mb-4">
                    <div style="font-size:60px;">⚠️</div>
                    <h5 style="font-weight:800;color:#dc3545;margin-top:10px;">
                        ${data.message}
                    </h5>
                </div>
                <button onclick="resetScanner()"
                        style="width:100%;background:#f8f9fa;color:#333;border:2px solid #eee;
                               padding:13px;border-radius:12px;font-size:14px;
                               font-weight:700;cursor:pointer;">
                    <i class="bi bi-arrow-repeat me-2"></i>Try Again
                </button>
            `;
        }

        // Auto hide after 8 seconds
        setTimeout(() => resetScanner(), 8000);
    }

    function resetScanner() {
        document.getElementById('resultBox').style.display = 'none';
        document.getElementById('instructionsBox').style.display = 'block';
        document.getElementById('manualRef').value = '';
    }
</script>
@endpush

@endsection